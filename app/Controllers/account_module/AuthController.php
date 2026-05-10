<?php

namespace App\Controllers\account_module;

use App\Core\Controller;
use App\Models\User;

class AuthController extends Controller
{
    public function signin()
    {
        return $this->render('signin');
    }

    public function login()
    {
        $identifier = $_POST['identifier'] ?? '';
        $password = $_POST['password'] ?? '';

        if (empty($identifier) || empty($password)) {
            return $this->render('signin', ['error' => 'Please fill in all fields']);
        }

        $user = User::findByIdentifier($identifier);

        if ($user && password_verify($password, $user['password'])) {
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            
            header('Location: ' . $this->getBaseUrl() . 'feed');
            exit;
        }

        return $this->render('signin', ['error' => 'Invalid username/email or password']);
    }

    public function signup()
    {
        return $this->render('signup');
    }

    public function register()
    {
        $username = $_POST['username'] ?? '';
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if (empty($username) || empty($email) || empty($password) || empty($confirmPassword)) {
            return $this->render('signup', ['error' => 'Please fill in all fields']);
        }

        if ($password !== $confirmPassword) {
            return $this->render('signup', ['error' => 'Passwords do not match']);
        }

        if (strlen($password) < 6) {
            return $this->render('signup', ['error' => 'Password must be at least 6 characters']);
        }

        // Check if user already exists
        if (User::findByIdentifier($username) || User::findByIdentifier($email)) {
            return $this->render('signup', ['error' => 'Username or email already exists']);
        }

        // Create user
        User::create($username, $email, password_hash($password, PASSWORD_DEFAULT));

        // Auto-login after signup
        $user = User::findByIdentifier($username);
        if ($user) {
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header('Location: ' . $this->getBaseUrl() . 'feed');
            exit;
        }

        return $this->render('signup', ['error' => 'Registration failed, please try again']);
    }

    public function logout()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        session_destroy();
        header('Location: ' . $this->getBaseUrl() . 'signin');
        exit;
    }
}
