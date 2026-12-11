<?php

namespace App\R301\Model;

use PDO;

Class User {
    private $conn;

    function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function add($identifiant, $password, $mail) {
        $query = "INSERT INTO users (identifiant, password, mail, create_time, isAdmin) VALUES (:identifiant, :password, :mail, NOW(), 0)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':identifiant', $identifiant);
        $stmt->bindParam(':password', $password);
        $stmt->bindParam(':mail', $mail);
        return $stmt->execute();
    }

    public function findByIdentifiant($identifiant) {
        $query = "SELECT * FROM users WHERE identifiant = :identifiant";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':identifiant', $identifiant);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateMail($id, $mail) {
        $query = "UPDATE users SET mail = :mail WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':mail', $mail);
        return $stmt->execute();
    }
}