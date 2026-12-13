<?php

declare(strict_types=1);

namespace App\Repository;

use App\Models\Product;

interface IProductRepository
{
    /**
     * Busca un producto por id
     * @param string $id
     * @return Product
     */
    public function findById(string $id): Product;

    /**
     * Busca productos por nombre.
     * @param string $name
     * @return Product[]
     */
    public function findByName(string $name): array;

    /**
     * Retorna todos los productos.
     * @return Product[]
     */
    public function findAll(): array;

    /**
     * @return Product[]
     */
    public function findPage(int $page, int $size): array;

    public function countAll(): int;

    /**
     * Inserta o crea un producto
     * @param Product $product
     * @return Product
     */
    public function upsert(Product $product): Product;

    /**
     * Elimina un producto
     * @param string $id
     * @return void
     */
    public function delete(string $id): bool;

    /**
     * Elimina varios productos
     * @param string[] $ids
     * @return void
     */
    public function deleteAll(array $ids): void;
}
