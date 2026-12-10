<?php

declare(strict_types=1);

namespace App\Controller;

use PDO;

class HealthController
{
    public function __construct(
        private readonly PDO $connection
    ) {
    }

    public function index(): void
    {
        $this->connection->query('SELECT 1');

        header('Content-Type: application/json');

        echo json_encode([
            'status' => 'ok',
            'database' => 'connected',
        ]);
    }
}
