<?php

use App\R301\Model\Database;

require_once __DIR__ . '/../../config/Database.php';

class User
{
    private $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function find($id)
    {
        $stmt = $this->conn->prepare('SELECT * FROM users WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function findBy(array $params)
    {
        if (!$params || array_diff(array_keys($params), ['id', 'nom', 'email'])) {
            throw new InvalidArgumentException('Critères de recherche utilisateur invalides.');
        }
        $conditions = array_map(function ($key) {
            return "$key = :$key";
        }, array_keys($params));
        $stmt = $this->conn->prepare('SELECT * FROM users WHERE ' . implode(' AND ', $conditions));
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function add($nom, $email, $password)
    {
        $stmt = $this->conn->prepare('INSERT INTO users (nom, email, password, date_inscription)
            VALUES (:nom, :email, :password, NOW())');
        return $stmt->execute(['nom' => $nom, 'email' => $email, 'password' => $password]);
    }

}
