<?php

namespace App\Controllers;

use App\Core\Controller;

class UserController extends Controller
{
    public function profile()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . $this->getBaseUrl() . 'signin');
            exit;
        }

        // Get user data
        $user = \App\Models\User::findById($_SESSION['user_id']);
        $notes = \App\Models\slumNotes::getByUserId($_SESSION['user_id']);

        return $this->render('profile', ['user' => $user, 'notes' => $notes]);
    }

    public function notifications()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . $this->getBaseUrl() . 'signin');
            exit;
        }

        // Placeholder for notifications
        $notifications = []; // In future, fetch from DB

        return $this->render('notifications', ['notifications' => $notifications]);
    }

    public function messages()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . $this->getBaseUrl() . 'signin');
            exit;
        }

        // Placeholder for messages
        $messages = []; // In future, fetch from DB

        return $this->render('messages', ['messages' => $messages]);
    }
}