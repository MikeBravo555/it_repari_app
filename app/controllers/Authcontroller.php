<?php
// app/Controllers/AuthController.php

class AuthController
{
    // Show the login form
    public static function showLogin()
    {
        require __DIR__ . '/../Views/auth/login.php';
    }

    // Handle login submission
    public static function login()
    {
        global $pdo;
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        // Fetch user by email
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // Successful login
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_role'] = $user['role_id'];

            // Redirect based on role
            switch ($user['role_id']) {
                case 1:
                    header("Location: " . BASE_URL . "/customer/dashboard");
                    break;
                case 2:
                    header("Location: " . BASE_URL . "/reception");
                    break;
                case 3:
                    header("Location: " . BASE_URL . "/repair");
                    break;
                case 4:
                    header("Location: " . BASE_URL . "/billing");
                    break;
                case 5:
                    header("Location: " . BASE_URL . "/dispatch");
                    break;
                default:
                    header("Location: " . BASE_URL . "/login");
            }
            exit;
        }

        // Failed login: flash error and go back
        $_SESSION['flash_error'] = "Invalid email or password.";
        header("Location: " . BASE_URL . "/login");
        exit;
    }

    // Show the registration form
    public static function showRegister()
    {
        require __DIR__ . '/../Views/auth/register.php';
    }

    // Handle registration submission
    public static function register()
    {
        global $pdo;
        $name     = trim($_POST['name'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
        $phone    = trim($_POST['phone'] ?? '');
        $address  = trim($_POST['address'] ?? '');

        // Insert new user as Customer (role_id = 1)
        $stmt = $pdo->prepare("
            INSERT INTO users (role_id, name, email, password, phone, address)
            VALUES (1, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([$name, $email, $password, $phone, $address]);

        // Flash success message
        $_SESSION['flash_success'] = "Registration successful! You can now log in.";

        // Redirect to login
        header("Location: " . BASE_URL . "/login");
        exit;
    }
}
