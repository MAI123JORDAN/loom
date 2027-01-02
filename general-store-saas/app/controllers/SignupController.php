<?php
// controllers/SignupController.php
session_start();

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../models/User.php';

if (isset($_POST['submit'])) {
    $firstname     = trim($_POST['first_name'] ?? '');
    $lastname      = trim($_POST['last_name'] ?? '');
    $email         = trim($_POST['email'] ?? '');
    $password      = $_POST['password'] ?? '';
    $business_name = trim($_POST['business_name'] ?? '');
    $business_type = trim($_POST['business_type'] ?? '');
    $terms         = $_POST['terms'] ?? ''; // Assuming a checkbox named "terms"

    // 1. Validate inputs
    if (empty($firstname) || empty($lastname) || empty($email) || empty($password) || empty($business_name) || empty($business_type)) {
        $_SESSION['error'] = "Please fill in all fields.";
        header("Location: ../views/signup.php");
        exit;
    }

    if (empty($terms)) {
        $_SESSION['error'] = "You must accept the terms and privacy policy.";
        header("Location: ../views/signup.php");
        exit;
    }

    // 2. Call the User Model
    try {
        $userModel = new User($conn);
        $isCreated = $userModel->create($firstname, $lastname, $email, $password, $business_name, $business_type);

        if ($isCreated) {
            $_SESSION['success'] = "Account created! You can now log in.";
            header("Location: login.php");
        } else {
            $_SESSION['error'] = "That email is already registered.";
            header("Location: signup.php");
        }
        exit;

    } catch (PDOException $e) {
        $_SESSION['error'] = "Something went wrong on our end. Please try again.";
        header("Location: signup.php");
        exit;
    }
}
