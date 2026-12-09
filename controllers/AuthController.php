<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../models/User.php';

class AuthController
{
    private User $userModel;

    public function __construct(PDO $pdo)
    {
        $this->userModel = new User($pdo);
    }

    public function register(): void
    {
        $errors = [];
        $old = ['name' => '', 'email' => ''];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name     = trim($_POST['name'] ?? '');
            $email    = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $confirm  = $_POST['confirm'] ?? '';
            $old = ['name' => $name, 'email' => $email];

            if (mb_strlen($name) < 2) {
                $errors[] = 'Name must be at least 2 characters.';
            }
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Please enter a valid email.';
            }
            if (strlen($password) < 6) {
                $errors[] = 'Password must be at least 6 characters.';
            }
            if ($password !== $confirm) {
                $errors[] = 'Passwords do not match.';
            }
            if (!$errors && $this->userModel->findByEmail($email)) {
                $errors[] = 'This email is already registered.';
            }

            if (!$errors) {
                $this->userModel->create($name, $email, $password);
                header('Location: login.php?registered=1');
                exit;
            }
        }

        include __DIR__ . '/../views/register.php';
    }

    public function login(): void
    {
        $errors = [];
        $old = ['email' => ''];
        $success = isset($_GET['registered']) ? 'Account created. Please log in.' : '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email    = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $old = ['email' => $email];

            $user = $this->userModel->findByEmail($email);

            if ($user && password_verify($password, $user['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['user'] = [
                    'id'   => $user['id'],
                    'name' => $user['name'],
                    'role' => $user['role'],
                ];
                header('Location: dashboard.php');
                exit;
            }
            $errors[] = 'Invalid email or password.';
        }

        include __DIR__ . '/../views/login.php';
    }

    public function logout(): void
    {
        $_SESSION = [];
        session_destroy();
        header('Location: login.php');
        exit;
    }

    public function requireLogin(): array
    {
        if (empty($_SESSION['user'])) {
            header('Location: login.php');
            exit;
        }
        return $_SESSION['user'];
    }
}
