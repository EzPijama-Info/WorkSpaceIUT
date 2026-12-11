<?php

require_once __DIR__ . '/Database.php';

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
        if (!$params || array_diff(array_keys($params), ['id', 'identifiant', 'mail', 'isAdmin'])) {
            throw new InvalidArgumentException('Critères de recherche utilisateur invalides.');
        }
        $conditions = array_map(function ($key) {
            return "$key = :$key";
        }, array_keys($params));
        $stmt = $this->conn->prepare('SELECT * FROM users WHERE ' . implode(' AND ', $conditions));
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function add($identifiant, $mail, $password)
    {
        $stmt = $this->conn->prepare('INSERT INTO users (identifiant, password, mail, create_time, isAdmin)
            VALUES (:identifiant, :password, :mail, NOW(), 0)');
        return $stmt->execute(['identifiant' => $identifiant, 'password' => $password, 'mail' => $mail]);
    }

}
