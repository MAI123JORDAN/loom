<?php
// controllers/LoginController.php
session_start();

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../models/User.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // 1. Validate inputs
    if (empty($email) || empty($password)) {
        $_SESSION['error'] = "Please enter both email and password.";
        header("Location: ../views/login.php");
        exit;
    }

    // 2. Fetch user and verify password
    try {
        $userModel = new User($conn);
        $user = $userModel->findByEmail($email);

        if ($user && password_verify($password, $user['password_hash'])) {
            // Store useful StoreFlow user data in session
            $_SESSION['user_id']       = $user['user_id'];
            $_SESSION['first_name']    = $user['first_name'];
            $_SESSION['business_name'] = $user['business_name'];

            header("Location: dashboard.php");
        } else {
            $_SESSION['error'] = "Invalid email or password.";
            header("Location: login.php");
        }
        exit;

    } catch (PDOException $e) {
        $_SESSION['error'] = "Login failed due to a server error. Please try again.";
        header("Location: login.php");
        exit;
    }
}
