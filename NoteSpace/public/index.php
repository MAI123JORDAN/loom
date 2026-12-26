<?php

declare(strict_types=1);

// Load the controller directly so a beginner can follow each file include.
require_once __DIR__ . '/../app/controllers/HomeController.php';
require_once __DIR__ . '/../app/controllers/AuthController.php';
require_once __DIR__ . '/../app/models/User.php';
require_once __DIR__ . '/../app/core/database.php';
require_once __DIR__ . '/../app/core/session.php';

// Start sessions before controllers read or update authentication data.
startSecureSession();

// The page query parameter selects which controller action to run.
$page = $_GET['page'] ?? 'home';

switch ($page) {
    case 'home':
        $homeController = new HomeController();
        $homeController->index();
        break;

    case 'register':
        $authController = new AuthController(getDatabaseConnection());
        $authController->register();
        break;

    case 'login':
        $authController = new AuthController(getDatabaseConnection());
        $authController->login();
        break;

    case 'logout':
        $authController = new AuthController(getDatabaseConnection());
        $authController->logout();
        break;

    case 'dashboard':
        require_once __DIR__ . '/../app/views/dashboard.php';
        break;

    default:
        http_response_code(404);
        require_once __DIR__ . '/../app/views/errors/404.php';
        break;
}
