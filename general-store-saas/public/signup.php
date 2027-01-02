<?php

declare(strict_types=1);

// Check whether the user submitted the signup form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Load the controller responsible for registration
    require_once __DIR__ . '/../app/controllers/SignupController.php';

    exit;
}

// If it is a GET request, display the signup page
require_once __DIR__ . '/../app/controllers/PageController.php';

$controller = new PageController();

$controller->signup();