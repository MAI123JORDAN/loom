<?php

declare(strict_types=1);

class PageController
{
    // Display the homepage
    public function home(): void
    {
        $pageTitle = 'StoreFlow | Run your store with clarity';

        require __DIR__ . '/../views/index.php';
    }

    // Display the login page
    public function login(): void
    {
        $pageTitle = 'Sign in | StoreFlow';

        require __DIR__ . '/../views/login.php';
    }

    // Display the signup page
    public function signup(): void
    {
        $pageTitle = 'Create your account | StoreFlow';

        require __DIR__ . '/../views/signup.php';
    }

    // Display the dashboard
    public function dashboard(): void
    {
        // Start the session if it hasn't already started
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Prevent users who are not logged in from accessing dashboard
        if (!isset($_SESSION['user_id'])) {
            header("Location: login.php");
            exit;
        }

        $pageTitle = 'Dashboard | StoreFlow';

        require __DIR__ . '/../views/dashboard.php';
    }
}