<?php

namespace App\Models;

use App\Core\App;

class User
{
    public static function findByIdentifier($identifier)
    {
        $stmt = App::$app->db->pdo->prepare("SELECT * FROM users WHERE username = :identifier OR email = :identifier");
        $stmt->execute(['identifier' => $identifier]);
        return $stmt->fetch();
    }

    public static function findById($id)
    {
        $stmt = App::$app->db->pdo->prepare("SELECT id, username, email, created_at FROM users WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }
}
