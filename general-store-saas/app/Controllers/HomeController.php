<?php

declare(strict_types=1);

class HomeController
{
    public function index(): void
    {
        $pageTitle = 'StoreFlow | Run your store with clarity';
        require dirname(__DIR__) . '/Views/pages/home.php';
    }
}
