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

    public function all(): void
    {
        try {
            header('Content-Type: application/json');
            $products = $this->productService->getAll();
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
            $this->validate($product);
            $product = new \App\Models\Product(null, $product->getName(), $product->getDescription(), $product->getPrice());
            $stored = $this->productService->upsert($product);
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
            $current = $this->productService->getById($id);
            if (!$current) {
                throw new DCACException('Producto con ID ' . $id . ' no encontrado', HttpStatusCodes::NOT_FOUND);
            }
            $current->setName($product->getName());
            $current->setDescription($product->getDescription());
            $current->setPrice($product->getPrice());
            $current->setUpdatedAt(new \DateTime());
            $this->productService->upsert($current);
            http_response_code(HttpStatusCodes::OK);
            echo json_encode($current);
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
            $current =$this->productService->getById($id);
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

    private function validate(Product $product): void
    {
        if (empty($product->getName())) {
            throw new DCACException('El campo name es obligatorio', HttpStatusCodes::BAD_REQUEST);
        }
        if (empty($product->getDescription())) {
            throw new DCACException('El campo description es obligatorio', HttpStatusCodes::BAD_REQUEST);
        }
        if (!is_numeric($product->getPrice()) || $product->getPrice() < 0) {
            throw new DCACException('El campo price debe ser un número positivo', HttpStatusCodes::BAD_REQUEST);
        }
    }
}
