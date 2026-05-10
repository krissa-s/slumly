<?php

namespace App\Models;

use App\Core\App;

class slumNotes
{
    public static function create($userId, $content)
    {
        $stmt = App::$app->db->pdo->prepare("INSERT INTO slum_notes (user_id, content) VALUES (:user_id, :content)");
        return $stmt->execute([
            'user_id' => $userId,
            'content' => $content
        ]);
    }

    public static function getByUserId($userId)
    {
        $stmt = App::$app->db->pdo->prepare("SELECT * FROM slum_notes WHERE user_id = :user_id ORDER BY created_at DESC");
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll();
    }

    public static function getAll()
    {
        $stmt = App::$app->db->pdo->query("
            SELECT slum_notes.*, users.username 
            FROM slum_notes 
            LEFT JOIN users ON slum_notes.user_id = users.id 
            ORDER BY created_at DESC
        ");
        return $stmt->fetchAll();
    }
}
