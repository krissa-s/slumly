<?php

namespace App\Core;

class App
{
    public Router $router;
    public Database $db;
    public static App $app;

    public function __construct()
    {
        self::$app = $this;
        $this->router = new Router();
        
        $this->db = new Database([
            'host' => $_ENV['DB_HOST'] ?? '127.0.0.1',
            'port' => $_ENV['DB_PORT'] ?? '3306',
            'database' => $_ENV['DB_DATABASE'] ?? 'slumly_db',
            'username' => $_ENV['DB_USERNAME'] ?? 'root',
            'password' => $_ENV['DB_PASSWORD'] ?? '',
        ]);
    }

    public function run()
    {
        echo $this->router->resolve();
    }
}
