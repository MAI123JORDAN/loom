<?php

declare(strict_types=1);

// Start a browser session with safer cookie settings before sending page output.
function startSecureSession(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    session_set_cookie_params([
        'httponly' => true,
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'samesite' => 'Lax',
    ]);

    session_start();
}

// Create or reuse a random token used to protect forms from CSRF requests.
function getCsrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

// Compare the submitted token with the session token before changing data.
function hasValidCsrfToken(): bool
{
    $submittedToken = $_POST['csrf_token'] ?? '';
    $sessionToken = $_SESSION['csrf_token'] ?? '';

    return is_string($submittedToken)
        && is_string($sessionToken)
        && $sessionToken !== ''
        && hash_equals($sessionToken, $submittedToken);
}

// Redirect visitors who do not have an authenticated user in the session.
function requireLogin(): void
{
    if (empty($_SESSION['user_id'])) {
        header('Location: /?page=login');
        exit;
    }
}
