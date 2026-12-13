<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Services\IProductService;
use App\Models\Product;
use App\Exceptions\DCACException;
use App\Utils\HttpStatusCodes;

class ProductController
{
    public function __construct(
        private readonly IProductService $productService
    ) {
    }

    public function all(int $page, int $size): void
    {
        try {
            header('Content-Type: application/json');
            $products = $this->productService->getPage($page, $size);
            http_response_code(HttpStatusCodes::OK);
            echo json_encode($products);
        } catch (DCACException $e) {
            http_response_code($e->getCode() ?: HttpStatusCodes::BAD_REQUEST);
            echo json_encode(['error' => $e->getMessage()]);
        } catch (\Exception $e) {
            http_response_code($e->getCode() ?: HttpStatusCodes::INTERNAL_SERVER_ERROR);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

    public function show(string $id): void
    {
        try {
            header('Content-Type: application/json');
            $product = $this->productService->getById($id);
            http_response_code(HttpStatusCodes::OK);
            echo json_encode($product);
        } catch (DCACException $e) {
            http_response_code($e->getCode() ?: HttpStatusCodes::BAD_REQUEST);
            echo json_encode(['error' => $e->getMessage()]);
        } catch (\Exception $e) {
            http_response_code($e->getCode() ?: HttpStatusCodes::INTERNAL_SERVER_ERROR);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

    public function store(Product $product): void
    {
        try {
            header('Content-Type: application/json');
            $stored = $this->productService->create($product);
            http_response_code(HttpStatusCodes::CREATED);
            echo json_encode($stored);
        } catch (DCACException $e) {
            http_response_code($e->getCode() ?: HttpStatusCodes::BAD_REQUEST);
            echo json_encode(['error' => $e->getMessage()]);
        } catch (\Exception $e) {
            http_response_code(HttpStatusCodes::INTERNAL_SERVER_ERROR);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

    public function update(string $id, Product $product): void
    {
        try {
            header('Content-Type: application/json');
            $stored = $this->productService->update($id, $product);
            http_response_code(HttpStatusCodes::OK);
            echo json_encode($stored);
        } catch (DCACException $e) {
            http_response_code($e->getCode() ?: HttpStatusCodes::BAD_REQUEST);
            echo json_encode(['error' => $e->getMessage()]);
        } catch (\Exception $e) {
            http_response_code(HttpStatusCodes::INTERNAL_SERVER_ERROR);
            echo json_encode(['error' => 'No se pudo actualizar el producto']);
        }
    }

    public function destroy(string $id): void
    {
        try {
            header('Content-Type: application/json');
            $current = $this->productService->getById($id);
            if (!$current) {
                throw new DCACException('Producto con ID ' . $id . ' no encontrado', HttpStatusCodes::NOT_FOUND);
            }
            $this->productService->delete($id);
            http_response_code(HttpStatusCodes::NO_CONTENT);
            echo json_encode(['message' => 'Se eliminó el producto con ID ' . $id]);
        } catch (DCACException $e) {
            http_response_code($e->getCode() ?: HttpStatusCodes::BAD_REQUEST);
            echo json_encode(['error' => $e->getMessage()]);
        } catch (\Exception $e) {
            http_response_code(HttpStatusCodes::INTERNAL_SERVER_ERROR);
            echo json_encode(['error' => 'No se pudo eliminar el producto ' . $id]);
        }
    }
}
