<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/app/Controllers/AuthController.php';

$controller = new AuthController();
$controller->showSignup();
