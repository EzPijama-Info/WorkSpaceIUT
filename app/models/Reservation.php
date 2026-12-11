<?php

namespace App\Models;

use Config\Database;
use PDO;

Class Reservation {
    private $conn;

    // tarifs des options et TVA (les tarifs des espaces dans la base sont HT)
    const PRIX_ECRAN = 5;   // option Écran : forfait
    const PRIX_CAFE = 3;    // option Café : par heure
    const TVA = 0.20;

    // Constructeur
    function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    // Calcul du prix TTC : même formule que le simulateur JavaScript.
    // Le serveur recalcule toujours le prix : on ne fait pas confiance à celui du navigateur.
    public static function calculerPrix($tarif_horaire, $duree, array $options) {
        $ht = $tarif_horaire * $duree;
        if (in_array('ecran', $options, true)) {
            $ht += self::PRIX_ECRAN;
        }
        if (in_array('cafe', $options, true)) {
            $ht += self::PRIX_CAFE * $duree;
        }
        return round($ht * (1 + self::TVA), 2);
    }

    // Anti-conflit : renvoie true si aucune réservation n'existe pour cet espace à cette date
    public function estDisponible($espace_id, $date) {
        $query = "SELECT COUNT(*) FROM reservations WHERE espace_id = :espace_id AND date_reservation = :date_reservation";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':espace_id', $espace_id);
        $stmt->bindParam(':date_reservation', $date);
        $stmt->execute();
        return $stmt->fetchColumn() == 0;
    }

    public function add($espace_id, $utilisateur_id, $date, $duree, $options, $prix_total) {
        $query = "INSERT INTO reservations (espace_id, utilisateur_id, date_reservation, duree, options, prix_total)
                  VALUES (:espace_id, :utilisateur_id, :date_reservation, :duree, :options, :prix_total)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':espace_id', $espace_id);
        $stmt->bindParam(':utilisateur_id', $utilisateur_id);
        $stmt->bindParam(':date_reservation', $date);
        $stmt->bindParam(':duree', $duree);
        $stmt->bindParam(':options', $options);
        $stmt->bindParam(':prix_total', $prix_total);
        $stmt->execute();
        return $this->conn->lastInsertId();
    }
}