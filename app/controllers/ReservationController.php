<?php

namespace App\Controllers;

use App\Models\Espace;
use App\Models\Reservation;

class ReservationController {

    private $reservationModel;
    private $espaceModel;

    public function __construct() {
        $this->reservationModel = new Reservation();
        $this->espaceModel = new Espace();
    }

    // Fonction permettant d'afficher le formulaire de réservation (utilisateur connecté uniquement)
    function ajouter($id_espace = null) {
        if (!isset($_SESSION['id'])) {
            $_SESSION['message'] = ['warning' => 'Vous devez être connecté pour réserver'];
            header('Location: ?c=User&a=connexion');
            exit;
        }

        $espaces = $this->espaceModel->tous();
        // salle présélectionnée si on arrive depuis le catalogue (?c=Reservation&a=ajouter&id=2)
        $espaceChoisi = $id_espace;
        require_once __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'views' . DIRECTORY_SEPARATOR . 'Reservation' . DIRECTORY_SEPARATOR . 'ajout.php';
    }

    // Fonction permettant d'enregistrer la réservation : 2e validation, côté serveur
    function enregistrer() {
        if (!isset($_SESSION['id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            $_SESSION['message'] = ['danger' => 'Action non autorisée'];
            header('Location: ?c=home');
            exit;
        }

        // récupération des données du formulaire
        $espace_id = (int) ($_POST['espace_id'] ?? 0);
        $date = $_POST['date_reservation'] ?? '';
        $duree = (int) ($_POST['duree'] ?? 0);
        // on ne garde que les options connues (le navigateur peut envoyer n'importe quoi)
        $options = array_values(array_intersect($_POST['options'] ?? [], ['ecran', 'cafe']));

        // validation côté serveur
        $erreurs = [];

        $espace = $this->espaceModel->trouver($espace_id);
        if (!$espace) {
            $erreurs[] = 'Espace inconnu.';
        }

        // la date doit être valide (AAAA-MM-JJ) et strictement dans le futur
        $d = \DateTime::createFromFormat('Y-m-d', $date);
        if (!$d || $d->format('Y-m-d') !== $date) {
            $erreurs[] = 'La date est obligatoire (format AAAA-MM-JJ).';
        } elseif ($date <= date('Y-m-d')) {
            $erreurs[] = 'La date doit être dans le futur.';
        }

        if ($duree < 1 || $duree > 8) {
            $erreurs[] = 'La durée doit être comprise entre 1 et 8 heures.';
        }

        // anti-conflit : vérifié seulement si le reste est correct
        if (count($erreurs) == 0 && !$this->reservationModel->estDisponible($espace_id, $date)) {
            $erreurs[] = 'Cet espace est déjà réservé à cette date.';
        }

        if (count($erreurs) > 0) {
            $_SESSION['message'] = ['danger' => implode(' ', $erreurs)];
            header('Location: ?c=Reservation&a=ajouter&id=' . $espace_id);
            exit;
        }

        // le prix est recalculé par le serveur
        $prix_total = Reservation::calculerPrix((float) $espace['tarif_horaire'], $duree, $options);

        try {
            $this->reservationModel->add($espace_id, $_SESSION['id'], $date, $duree, implode(',', $options), $prix_total);
        } catch (\PDOException $e) {
            // la clé UNIQUE (espace_id, date_reservation) de la base protège si deux personnes réservent en même temps
            $_SESSION['message'] = ['danger' => "Cet espace vient d'être réservé à cette date."];
            header('Location: ?c=Reservation&a=ajouter&id=' . $espace_id);
            exit;
        }

        $_SESSION['message'] = ['success' => 'Réservation confirmée : ' . number_format($prix_total, 2, ',', ' ') . ' € TTC'];
        header('Location: ?c=home');
        exit;
    }
}