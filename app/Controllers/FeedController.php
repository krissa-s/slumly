<?php

namespace App\Controllers;

use App\Core\Controller;

class FeedController extends Controller
{
    public function index()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['user_id'])) {
            header('Location: /signin');
            exit;
        }
        $notes = \App\Models\slumNotes::getAll();

        return $this->render('feed', ['notes' => $notes]);
    }
    public function createNote()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['user_id'])) {
            header('Location: /signin');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['content'])) {
            \App\Models\slumNotes::create($_SESSION['user_id'], $_POST['content']);
        }

        header('Location: ' . $this->getBaseUrl() . 'feed');
        exit;
    }
}
