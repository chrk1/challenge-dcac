<?php

declare(strict_types=1);

namespace App\Repository;

use PDO;
use App\Database\IConnectionProvider;
use App\Repository\IProductRepository;
use App\Model\Product;

class ProductRepository implements IProductRepository
{
    private PDO $connection;

    public function __construct(IConnectionProvider $connectionProvider)
    {
        $this->connection = $connectionProvider->getConnection();
    }

    public function findById(string $id): Product
    {
        $stmt = $this->connection->prepare('SELECT * FROM products WHERE id = :id');
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$data) {
            throw new \Exception("Product not found");
        }

        return new Product($data['id'], $data['name'], (float)$data['price']);
    }

    public function findByName(string $name): array
    {
        $stmt = $this->connection->prepare('SELECT * FROM products WHERE name LIKE :name');
        $likeName = '%' . $name . '%';
        $stmt->bindParam(':name', $likeName);
        $stmt->execute();
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map(fn($item) => new Product($item['id'], $item['name'], (float)$item['price']), $data);
    }

    public function findAll(): array
    {
        $stmt = $this->connection->query('SELECT * FROM products');
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map(fn($item) => new Product($item['id'], $item['name'], (float)$item['price']), $data);
    }

    public function upsert(Product $product): void
    {
        $stmt = $this->connection->prepare('INSERT INTO products (id, name, price)'
            .' VALUES (:id, :name, :price)'
            .' ON DUPLICATE KEY UPDATE name = :name, price = :price');
        $stmt->bindValue(':id', $product->getId());
        $stmt->bindValue(':name', $product->getName());
        $stmt->bindValue(':price', $product->getPrice());
        $stmt->execute();
    }

    public function delete(Product $product): void
    {
        $stmt = $this->connection->prepare('DELETE FROM products WHERE id = :id');
        $stmt->bindValue(':id', $product->getId());
        $stmt->execute();
    }
}
