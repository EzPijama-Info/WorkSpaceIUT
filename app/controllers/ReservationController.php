<?php

namespace App\Controllers;

use App\Models\Espace;
use App\Models\Reservation;

require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../models/Espace.php';
require_once __DIR__ . '/../models/Reservation.php';

class ReservationController {

    private Reservation $reservationModel;
    private Espace $espaceModel;

    public function __construct() {
        $this->reservationModel = new Reservation();
        $this->espaceModel = new Espace();
    }

    public function disponibilite(): void {
        $espaceId = filter_var($_GET['espace_id'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $date = $_GET['date_reservation'] ?? '';
        if ($espaceId === false || $this->erreurDate($date) !== null) {
            $this->json(['erreur' => 'Choisissez un espace et une date future valides.'], 400);
            return;
        }

        if (!$this->espaceModel->trouver($espaceId)) {
            $this->json(['erreur' => 'Espace inconnu.'], 404);
            return;
        }

        $this->json(['disponible' => $this->reservationModel->estDisponible($espaceId, $date)]);
    }

    public function mesReservations(): void {
        if (!isset($_SESSION['id'])) {
            header('Location: ?c=User&a=connexion');
            return;
        }

        $reservations = $this->reservationModel->pourUtilisateur((int) $_SESSION['id']);
        $jetonAnnulation = $_SESSION['jeton_annulation'] ??= bin2hex(random_bytes(32));
        require __DIR__ . '/../views/Reservation/liste.php';
    }

    public function annuler(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Allow: POST');
            $this->json(['erreur' => 'Méthode non autorisée.'], 405);
            return;
        }
        if (!isset($_SESSION['id'])) {
            $this->json(['erreur' => 'Connectez-vous pour annuler une réservation.'], 401);
            return;
        }

        $jeton = $_POST['jeton'] ?? '';
        if (!is_string($jeton) || !isset($_SESSION['jeton_annulation']) || !hash_equals($_SESSION['jeton_annulation'], $jeton)) {
            $this->json(['erreur' => 'Rechargez la page avant de réessayer.'], 403);
            return;
        }

        $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($id === false) {
            $this->json(['erreur' => 'Réservation invalide.'], 400);
            return;
        }
        if (!$this->reservationModel->annuler($id, (int) $_SESSION['id'])) {
            $this->json(['erreur' => 'Réservation introuvable.'], 404);
            return;
        }

        $this->json(['annulee' => true]);
    }

    private function json(array $donnees, int $statut = 200): void {
        http_response_code($statut);
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store');
        echo json_encode($donnees, JSON_UNESCAPED_UNICODE);
    }

    private function erreurDate(mixed $date): ?string {
        if (!is_string($date) || !preg_match('/\A\d{4}-\d{2}-\d{2}\z/', $date)) {
            return 'La date est obligatoire (format AAAA-MM-JJ).';
        }
        $jour = \DateTimeImmutable::createFromFormat('!Y-m-d', $date);
        if (!$jour || $jour->format('Y-m-d') !== $date) {
            return 'La date est invalide.';
        }
        return $date <= date('Y-m-d') ? 'La date doit être dans le futur.' : null;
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
            header('Location: ?c=Home&a=index');
            exit;
        }

        // récupération des données du formulaire
        $espace_id = (int) ($_POST['espace_id'] ?? 0);
        $date = $_POST['date_reservation'] ?? '';
        $duree = (int) ($_POST['duree'] ?? 0);
        // on ne garde que les options connues (le navigateur peut envoyer n'importe quoi)
        $optionsRecues = $_POST['options'] ?? [];
        $options = is_array($optionsRecues) ? array_intersect(['ecran', 'cafe'], array_filter($optionsRecues, 'is_string')) : [];

        // validation côté serveur
        $erreurs = [];

        $espace = $this->espaceModel->trouver($espace_id);
        if (!$espace) {
            $erreurs[] = 'Espace inconnu.';
        }

        // la date doit être valide (AAAA-MM-JJ) et strictement dans le futur
        $erreurDate = $this->erreurDate($date);
        if ($erreurDate !== null) {
            $erreurs[] = $erreurDate;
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

        if ($this->reservationModel->add($espace_id, $_SESSION['id'], $date, $duree, implode(',', $options), $prix_total) === false) {
            $_SESSION['message'] = ['danger' => "Cet espace vient d'être réservé à cette date."];
            header('Location: ?c=Reservation&a=ajouter&id=' . $espace_id);
            exit;
        }

        $_SESSION['message'] = ['success' => 'Réservation confirmée : ' . number_format($prix_total, 2, ',', ' ') . ' € TTC'];
        header('Location: ?c=Reservation&a=mesReservations');
        exit;
    }
}
