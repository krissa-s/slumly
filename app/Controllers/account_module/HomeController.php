<?php

namespace App\Controllers\account_module;

use App\Core\Controller;

class HomeController extends Controller
{
    public function index()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (isset($_SESSION['user_id'])) {
            header('Location: ' . $this->getBaseUrl() . 'feed');
            exit;
        }

        return $this->render('home');
    }
}
