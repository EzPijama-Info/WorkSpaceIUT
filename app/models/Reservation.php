<?php

namespace App\Models;

use Config\Database;
use PDO;
Class Reservation {
    private $conn;
    const PRIX_ECRAN = 5;
    const PRIX_CAFE = 3;
    const TVA = 0.20;
    function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }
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
    public function estDisponible($espace_id, $date) {
        $query = "SELECT COUNT(*) FROM reservations WHERE espace_id = :espace_id AND date_reservation = :date_reservation";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':espace_id', $espace_id);
        $stmt->bindParam(':date_reservation', $date);
        $stmt->execute();
        return $stmt->fetchColumn() == 0;
    }
    public function pourUtilisateur(int $utilisateurId){
        $stmt = $this->conn->prepare(
            'SELECT r.id, e.nom, r.date_reservation, r.duree, r.prix_total
             FROM reservations r JOIN espaces e ON e.id = r.espace_id
             WHERE r.utilisateur_id = :utilisateur_id
             ORDER BY r.date_reservation, r.id'
        );
        $stmt->execute(['utilisateur_id' => $utilisateurId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function annuler(int $id, int $utilisateurId){
        $stmt = $this->conn->prepare(
            'DELETE FROM reservations WHERE id = :id AND utilisateur_id = :utilisateur_id'
        );
        $stmt->execute(['id' => $id, 'utilisateur_id' => $utilisateurId]);
        return $stmt->rowCount() === 1;
    }

    public function add($espace_id, $utilisateur_id, $date, $duree, $options, $prix_total){
        $query = "INSERT INTO reservations (espace_id, utilisateur_id, date_reservation, duree, options, prix_total)
                  VALUES (:espace_id, :utilisateur_id, :date_reservation, :duree, :options, :prix_total)
                  ON DUPLICATE KEY UPDATE id = reservations.id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':espace_id', $espace_id);
        $stmt->bindParam(':utilisateur_id', $utilisateur_id);
        $stmt->bindParam(':date_reservation', $date);
        $stmt->bindParam(':duree', $duree);
        $stmt->bindParam(':options', $options);
        $stmt->bindParam(':prix_total', $prix_total);
        $stmt->execute();
        if ($stmt->rowCount() !== 1) {
            return false;
        }
        return $this->conn->lastInsertId();
    }
}
