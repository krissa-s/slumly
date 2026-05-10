<?php

namespace App\Controllers;

use App\Core\Controller;

class AdminController extends Controller
{
    public function dashboard()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . $this->getBaseUrl() . 'signin');
            exit;
        }

        // Get analytics data
        $stats = $this->getAnalytics();

        return $this->render('admin/dashboard', ['stats' => $stats]);
    }

    private function getAnalytics()
    {
        $db = \App\Core\App::$app->db->pdo;

        // Total users
        $stmt = $db->query("SELECT COUNT(*) as total FROM users");
        $totalUsers = $stmt->fetch()['total'];

        // Total notes
        $stmt = $db->query("SELECT COUNT(*) as total FROM slum_notes");
        $totalNotes = $stmt->fetch()['total'];

        // Notes today
        $stmt = $db->prepare("SELECT COUNT(*) as total FROM slum_notes WHERE DATE(created_at) = CURDATE()");
        $stmt->execute();
        $notesToday = $stmt->fetch()['total'];

        // Users joined today
        $stmt = $db->prepare("SELECT COUNT(*) as total FROM users WHERE DATE(created_at) = CURDATE()");
        $stmt->execute();
        $usersToday = $stmt->fetch()['total'];

        // Recent notes
        $stmt = $db->query("SELECT slum_notes.*, users.username FROM slum_notes LEFT JOIN users ON slum_notes.user_id = users.id ORDER BY created_at DESC LIMIT 10");
        $recentNotes = $stmt->fetchAll();

        // Recent users
        $stmt = $db->query("SELECT username, created_at FROM users ORDER BY created_at DESC LIMIT 10");
        $recentUsers = $stmt->fetchAll();

        return [
            'totalUsers' => $totalUsers,
            'totalNotes' => $totalNotes,
            'notesToday' => $notesToday,
            'usersToday' => $usersToday,
            'recentNotes' => $recentNotes,
            'recentUsers' => $recentUsers
        ];
    }
}