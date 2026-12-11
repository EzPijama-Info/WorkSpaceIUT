<?php

namespace App\Models;

use Config\Database;
use PDO;

class Espace
{
    private $conn;

    function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }
    public function tous()
    {
        $requete = $this->conn->query('SELECT id, nom, capacite, tarif_horaire, equipements
                                            FROM espaces
                                            ORDER BY nom');
        return $requete->fetchAll(PDO::FETCH_ASSOC);
    }
    public function trouver(int $id)
    {
        $requete = $this->conn->prepare('SELECT id, nom, capacite, tarif_horaire, equipements
                                        FROM espaces
                                        WHERE id = :id');
        $requete->execute(['id' => $id]);
        return $requete->fetch(PDO::FETCH_ASSOC); // false si la salle n'existe pas
    }
    public function tarifHoraireMax()
    {
        $requete = $this->conn->query('SELECT COALESCE(MAX(tarif_horaire), 0) FROM espaces');
        return $requete->fetchColumn();
    }

    public function capaciteMax()
    {
        $requete = $this->conn->query('SELECT MAX(capacite) FROM espaces');
        return max(1, (int) $requete->fetchColumn());
    }
}
