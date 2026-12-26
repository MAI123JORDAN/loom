<?php

declare(strict_types=1);

class AuthController
{
    public function showLogin(): void
    {
        $pageTitle = 'Sign in | StoreFlow';
        require dirname(__DIR__) . '/Views/pages/login.php';
    }

    public function showSignup(): void
    {
        $pageTitle = 'Create your account | StoreFlow';
        require dirname(__DIR__) . '/Views/pages/signup.php';
    }

    // TODO: Add login() and register() POST handlers when implementing authentication.
    // Validate input on the server, use password_hash()/password_verify(), and rotate session IDs.
}
