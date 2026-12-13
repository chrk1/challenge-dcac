<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Product;
use App\Models\Pagination;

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
     * @return array{
     *     data: Product[],
     *     pagination: Pagination
     * }
     */
    public function getPage(int $page, int $size): array;

    /**
     * @param string $id ID del producto
     * @param Product $productData Datos del producto a actualizar.
     * @return Product Devuelve el producto actualizado.
     */
    public function update(string $id, Product $productData): Product;

    /**
     * @param Product $productData Datos del producto a insertar.
     * @return Product Devuelve el producto insertado.
     */
    public function create(Product $productData): Product;

    /**
     * @param string $id ID del producto a eliminar.
     */
    public function delete(string $id): void;

    /**
     * @param string[] $ids Lista de IDs de productos a eliminar.
     */
    public function deleteAll(array $ids): void;
}
