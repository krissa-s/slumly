<?php

namespace App\Core;

use PDO;

class Database
{
    public PDO $pdo;

    public function __construct(array $config)
    {
        $host = $config['host'] ?? 'db';
        $port = $config['port'] ?? '3306';
        $dbName = $config['database'] ?? '';
        $username = $config['username'] ?? 'root';
        $password = $config['password'] ?? '';

        $dsn = "mysql:host=$host;port=$port;dbname=$dbName";
        
        try {
            $this->pdo = new PDO($dsn, $username, $password);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            die("Could not connect to the database: " . $e->getMessage());
        }
    }
}
