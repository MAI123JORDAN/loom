<?php

declare(strict_types=1);

class HomeController
{
    public function index(): void
    {
        $title = 'NoteSpace';
        $contentView = dirname(__DIR__) . '/views/home.php';

        // The controller prepares page data, then includes the shared layout.
        require dirname(__DIR__) . '/views/layout.php';
    }
}
