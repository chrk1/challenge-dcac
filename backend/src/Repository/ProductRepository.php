<?php

declare(strict_types=1);

namespace App\Repository;

use PDO;
use App\Repository\IProductRepository;
use App\Models\Product;

class ProductRepository implements IProductRepository
{
    private PDO $connection;

    public function __construct(\App\Persistence\IConnectionProvider $connectionProvider)
    {
        $this->connection = $connectionProvider->getConnection();
    }

    public function findById(string $id): Product
    {
        $stmt = $this->connection->prepare('SELECT * FROM productos WHERE id = :id');
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$data) {
            throw new \Exception("Product not found");
        }

        return Product::of(
            $data['id'],
            $data['name'],
            $data['description'],
            (float)$data['price'],
            $data['created_at'],
            $data['updated_at']
        );
    }

    public function findByName(string $name): array
    {
        $stmt = $this->connection->prepare('SELECT * FROM productos WHERE name LIKE :name');
        $likeName = '%' . $name . '%';
        $stmt->bindParam(':name', $likeName);
        $stmt->execute();
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map(fn($item) => Product::of(
            $item['id'],
            $item['name'],
            $item['description'],
            (float)$item['price'],
            $item['created_at'],
            $item['updated_at']
        ), $data);
    }

    public function findAll(): array
    {
        $stmt = $this->connection->query('SELECT * FROM productos');
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return array_map(fn($item) => Product::of(
            $item['id'],
            $item['name'],
            $item['description'],
            (float)$item['price'],
            $item['created_at'],
            $item['updated_at']
        ), $data);
    }

    public function upsert(Product $product): Product
    {
        $stmt = $this->connection->prepare('INSERT INTO productos (id, name, description, price,'
            . ' created_at, updated_at)'
            . ' VALUES (:id, :name, :description, :price, :created_at, :updated_at)'
            . ' ON DUPLICATE KEY UPDATE name = :name, description = :description, price = :price,'
            . ' updated_at = :updated_at');
        $stmt->bindValue(':id', $product->getId());
        $stmt->bindValue(':name', $product->getName());
        $stmt->bindValue(':description', $product->getDescription());
        $stmt->bindValue(':price', $product->getPrice());
        $stmt->bindValue(':updated_at', $product->getUpdatedAt()->format('Y-m-d H:i:s'));
        $stmt->execute();
        return $product;
    }

    public function upsertAll(array $products): array
    {
        foreach ($products as $product) {
            $this->upsert($product);
        }
        return $products;
    }

    public function delete(string $id): void
    {
        $stmt = $this->connection->prepare('DELETE FROM productos WHERE id = :id');
        $stmt->bindValue(':id', $id);
        $stmt->execute();
    }

    public function deleteAll(array $ids): void
    {
        $inQuery = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $this->connection->prepare("DELETE FROM productos WHERE id IN ($inQuery)");
        foreach ($ids as $k => $id) {
            $stmt->bindValue(($k + 1), $id);
        }
        $stmt->execute();
    }
}
