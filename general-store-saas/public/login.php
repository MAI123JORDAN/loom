<?php

declare(strict_types=1);

// Check whether the user submitted the login form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Load the login controller
    require_once __DIR__ . '/../app/controllers/LoginController.php';

    exit;
}

// If it is a GET request, display the login page
require_once __DIR__ . '/../app/controllers/PageController.php';

$controller = new PageController();

$controller->login();