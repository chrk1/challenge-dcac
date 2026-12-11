<?php

declare(strict_types=1);

namespace App\Services;

use App\Repository\IProductRepository;
use App\Exceptions\DCACException;
use App\Utils\HttpStatusCodes;
use App\Models\Product;
use Respect\Validation\Validator as v;

class ProductService implements IProductService
{
    public function __construct(
        private readonly IProductRepository $repository
    ) {
    }

    public function getByName(string $name): array
    {
        return $this->repository->findByName($name);
    }

    public function getAll(): array
    {
        return $this->repository->findAll();
    }

    public function getById(string $id): Product
    {
        try {
            if (!v::stringType()->notEmpty()->numericVal()->positive()->isValid($id)) {
                throw new DCACException('El ID del producto debe ser un número positivo', HttpStatusCodes::BAD_REQUEST);
            }
            $product = $this->repository->findById($id);
            if (!$product) {
                throw new DCACException('Producto no encontrado', HttpStatusCodes::NOT_FOUND);
            }
            return $product;
        } catch (DCACException $e) {
            throw $e;
        } catch (\Exception $e) {
            throw new DCACException('No se pudo buscar el producto', HttpStatusCodes::CONFLICT, $e);
        }
    }

    public function upsert(Product $product): Product
    {
        try {
            return $this->repository->upsert($product);
        } catch (\Exception $e) {
            throw new DCACException('No se pudo guardar el producto', HttpStatusCodes::CONFLICT, $e);
        }
        return $this->repository->upsert($product);
    }

    public function upsertAll(array $products): array
    {
        if (empty($products)) {
            return [];
        }
        return $this->repository->upsertAll($products);
    }

    public function delete(string $id): void
    {
        if (v::stringType()->notEmpty()->numericVal()->positive()->isValid($id)) {
            throw new DCACException(
                'El ID del producto debe ser un número positivo',
                HttpStatusCodes::BAD_REQUEST
            );
        }
        $this->repository->delete($id);
    }

    public function deleteAll(array $ids): void
    {
        if (empty($ids)) {
            throw new DCACException(
                'No se proporcionaron IDs de productos para eliminar',
                HttpStatusCodes::BAD_REQUEST
            );
        }
        if (
            v::arrayType()->notEmpty()->each(v::stringType()->notEmpty()->numericVal()->positive())
            ->validate($ids) === false
        ) {
            throw new DCACException(
                'Los IDs de los productos deben ser números positivos',
                HttpStatusCodes::BAD_REQUEST
            );
        }
        $this->repository->deleteAll($ids);
    }
}
