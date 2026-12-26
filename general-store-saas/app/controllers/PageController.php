<?php

declare(strict_types=1);

/**
 * Displays the four StoreFlow pages.
 * Add your POST handling, validation and model calls here as you learn MVC.
 */
class PageController
{
    public function home(): void
    {
        $pageTitle = 'StoreFlow | Run your store with clarity';
        require __DIR__ . '/../views/index.php';
    }

    public function login(): void
    {
        $pageTitle = 'Sign in | StoreFlow';
        // TODO: Handle the login form when the backend is added.
        require __DIR__ . '/../views/login.php';
    }

    public function signup(): void
    {
        $pageTitle = 'Create your account | StoreFlow';
        // TODO: Handle the registration form when the backend is added.
        require __DIR__ . '/../views/signup.php';
    }

    public function dashboard(): void
    {
        $pageTitle = 'Dashboard | StoreFlow';
        // TODO: Check the user's session and redirect guests to login.php.
        require __DIR__ . '/../views/dashboard.php';
    }
}
