<?php

namespace App\R301\Model;

use PDO;

Class Database {

    private $host = '127.0.0.1';
    private $port = 3406;
    private $db_name = 'workspaceiut';
    private $username = 'root';
    private $password = '';
    public function getConnection(): PDO {
        $dsn = "mysql:host={$this->host};port={$this->port};dbname={$this->db_name};charset=utf8mb4";

        return new PDO($dsn, $this->username, $this->password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ]);

    }

}
