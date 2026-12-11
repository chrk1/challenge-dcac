<?php

declare(strict_types=1);

namespace App\Controllers;

use PDO;

class HealthController
{
    private readonly PDO $connection;
    public function __construct(
        private readonly \App\Persistence\IConnectionProvider $connectionProvider
    ) {
        $this->connection = $this->connectionProvider->getConnection();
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
