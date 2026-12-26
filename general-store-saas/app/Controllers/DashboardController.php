<?php

declare(strict_types=1);

class DashboardController
{
    public function index(): void
    {
        // TODO: Protect this route once authentication is implemented.
        // Example: start the session, verify the user, and redirect guests to login.php.
        $pageTitle = 'Overview | StoreFlow';
        $activePage = 'overview';
        require dirname(__DIR__) . '/Views/pages/dashboard.php';
    }
}
