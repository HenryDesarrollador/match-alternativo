<?php

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Student.php';

class AuthController {

    public function login() {
        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/auth/login.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    public function register() {
        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/auth/register.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    public function store() {
        $userId = User::create($_POST['email'], $_POST['password']);

        User::assignRole($userId, 'PRACTICANTE');

        Student::create($userId, $_POST);

        header('Location: /auth/login');
        exit;
    }

    public function authenticate() {
        $user = User::findByEmail($_POST['email']);

        if (!$user || !password_verify($_POST['password'], $user['password_hash'])) {
            die('Credenciales inválidas');
        }

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['roles']   = User::getRoles($user['id']);

        header('Location: /dashboard');
        exit;
    }

    public function logout() {
        session_destroy();
        header('Location: /');
    }
}