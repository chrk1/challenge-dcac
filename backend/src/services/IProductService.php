<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Product;

interface IProductService
{
    /**
     * @return Product Obtiene un producto por su ID.
     */
    public function getById(string $id): Product;

    /**
     * @return Product[] Obtiene una lista de productos que coinciden con el nombre proporcionado.
     */
    public function getByName(string $name): array;

    /**
     * @return Product[] Obtiene todos los productos disponibles.
     */
    public function getAll(): array;

    /**
     * @param Product $productData Datos del producto a insertar o actualizar.
     * @return Product Devuelve el producto insertado o actualizado.
     */
    public function upsert(Product $productData): Product;

    /**
     * @param Product[] $productsData Lista de productos a insertar o actualizar.
     * @return Product[] Devuelve la lista de productos insertados o actualizados.
     */
    public function upsertAll(array $productsData): array;

    /**
     * @param string $id ID del producto a eliminar.
     */
    public function delete(string $id): void;

    /**
     * @param string[] $ids Lista de IDs de productos a eliminar.
     */
    public function deleteAll(array $ids): void;
}
