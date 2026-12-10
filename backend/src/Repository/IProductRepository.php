<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\Product;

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
     * Inserta o crea un producto
     * @param Product $product
     * @return void
     */
    public function upsert(Product $product): void;

    /**
     * Elimina un producto
     * @param Product $product
     * @return void
     */
    public function delete(Product $product): void;
}
