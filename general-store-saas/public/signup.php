<?php


declare(strict_types=1);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/../app/controllers/signupController.php';
    exit;
}

require_once __DIR__ . '/../app/controllers/PageController.php';

$controller = new PageController();
$controller->signup();
