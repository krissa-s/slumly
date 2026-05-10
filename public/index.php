<?php

session_start();

require_once __DIR__ . '/../vendor/autoload.php';

use App\Core\App;
use Dotenv\Dotenv;

// Load environment variables
if (file_exists(__DIR__ . '/../.env')) {
    $dotenv = Dotenv::createImmutable(__DIR__ . '/../');
    $dotenv->load();
}

$app = new App();

// Load routes
require_once __DIR__ . '/../routes/web.php';

$app->run();
