<?php

declare(strict_types=1);

use App\Controllers\HealthController;
use App\Utils\HttpStatusCodes;
use App\Utils\PathUtils;
use App\Exceptions\DCACException;
use App\Utils\RequestUtils;

require_once __DIR__ . '/../../vendor/autoload.php';

try {
    $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $method = $_SERVER['REQUEST_METHOD'];

    if ($path !== '/api' && !str_starts_with($path, '/api/')) {
        if ($method !== 'GET') {
            http_response_code(HttpStatusCodes::METHOD_NOT_ALLOWED);
            header('Allow: GET');
            exit;
        }

        (new \App\Controllers\HomeController())->index();
        exit;
    }

    $connectionProvider = App\Persistence\MysqlConnectionProvider::getInstance();

    if ($path === '/api/health' && $method === 'GET') {
        $controller = new HealthController($connectionProvider);
        $controller->index();
        exit;
    }

    if (
        $path === '/api/currency-rate' && $method === 'GET'
    ) {
        $currencyRateProvider = new \App\Services\CurrencyRateProvider();
        $controller = new \App\Controllers\CurrencyRateController($currencyRateProvider);
        $controller->index();
        exit;
    }

    if (str_starts_with($path, '/api/products')) {
        $productRepository = new \App\Repository\ProductRepository($connectionProvider);
        $currencyRateProvider = new \App\Services\CurrencyRateProvider();
        $productService = new \App\Services\ProductService(
            $productRepository,
            $currencyRateProvider
        );
        $controller = new \App\Controllers\ProductController($productService);

        $id = PathUtils::getIdFromPath('/^\/api\/products\/([^\/]+)$/', $path);
        if ($method === 'GET') {
            if ($id === null) {
                try {
                    $pagination = RequestUtils::getPaginationParams($_GET);
                    $controller->all($pagination['page'], $pagination['size']);
                } catch (DCACException $e) {
                    header('Content-Type: application/json');
                    http_response_code($e->getCode() ?: HttpStatusCodes::BAD_REQUEST);
                    echo json_encode(['error' => $e->getMessage()]);
                }
            } else {
                $controller->show($id);
            }
            exit;
        }

        if ($method === 'DELETE' && $id !== null) {
            $controller->destroy($id);
            exit;
        }

        if (($method === 'POST' && $id === null) || ($method === 'PUT' && $id !== null)) {
            try {
                $input = json_decode(file_get_contents('php://input'), true);
                $requestProduct = RequestUtils::getRequestProduct($input);
            } catch (DCACException $e) {
                header('Content-Type: application/json');
                http_response_code($e->getCode() ?: HttpStatusCodes::BAD_REQUEST);
                echo json_encode(['error' => $e->getMessage()]);
                exit;
            }

            if ($method === 'POST') {
                $controller->store($requestProduct);
            } else {
                $controller->update($id, $requestProduct);
            }
            exit;
        }

        http_response_code(HttpStatusCodes::METHOD_NOT_ALLOWED);
        header('Allow: ' . ($id === null ? 'GET, POST' : 'GET, PUT, DELETE'));
        exit;
    }

    header('Content-Type: application/json');
    http_response_code(HttpStatusCodes::BAD_REQUEST);
    echo json_encode([
        'error' => 'Endpoint not found',
    ]);
} catch (Throwable $exception) {
    error_log((string) $exception);
    http_response_code(HttpStatusCodes::INTERNAL_SERVER_ERROR);

    header('Content-Type: application/json');

    echo json_encode([
        'error' => 'Internal server error',
    ]);
}
