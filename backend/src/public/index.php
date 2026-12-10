<?php

declare(strict_types=1);

use App\Controller\HealthController;

require_once __DIR__ . '/../../vendor/autoload.php';

header_remove("Server");

$host = $_ENV['DB_HOST'] ?? getenv('DB_HOST');
$database = $_ENV['MYSQL_DATABASE'] ?? getenv('MYSQL_DATABASE');
$username = $_ENV['MYSQL_USER'] ?? getenv('MYSQL_USER');
$password = $_ENV['MYSQL_PASSWORD'] ?? getenv('MYSQL_PASSWORD');

try {
    $connection = new PDO(
        "mysql:host={$host};dbname={$database};charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );

    $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $method = $_SERVER['REQUEST_METHOD'];

    if ($path === '/api/health' && $method === 'GET') {
        $controller = new HealthController($connection);
        $controller->index();
        exit;
    }

    http_response_code(404);

    header('Content-Type: application/json');

    echo json_encode([
        'error' => 'Endpoint not found',
    ]);

} catch (Throwable $exception) {
    http_response_code(500);

    header('Content-Type: application/json');

    echo json_encode([
        'error' => 'Internal server error',
    ]);
}
