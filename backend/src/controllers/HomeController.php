<?php

declare(strict_types=1);

namespace App\Controllers;

class HomeController
{
    public function index(): void
    {
        header('Content-Type: text/html; charset=UTF-8');
        require __DIR__ . '/../Views/index.php';
    }
}
