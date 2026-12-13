<?php

declare(strict_types=1);

namespace App\Repository;

use PDO;
use App\Repository\IProductRepository;
use App\Models\Product;
use App\Utils\HttpStatusCodes;
use App\Exceptions\DCACException;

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
            throw new DCACException("Producto con ID " . $id . " no encontrado.", HttpStatusCodes::NOT_FOUND);
        }

        return $this->mapToProduct($data);
    }

    public function findByName(string $name): array
    {
        $stmt = $this->connection->prepare('SELECT * FROM productos WHERE name LIKE :name ORDER BY id DESC');
        $likeName = '%' . $name . '%';
        $stmt->bindParam(':name', $likeName);
        $stmt->execute();
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map(fn($item) => $this->mapToProduct($item), $data);
    }

    public function findAll(): array
    {
        $stmt = $this->connection->query('SELECT * FROM productos ORDER BY id DESC');
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return array_map(fn($item) => $this->mapToProduct($item), $data);
    }

    public function findPage(int $page, int $size): array
    {
        $stmt = $this->connection->prepare(
            'SELECT * FROM productos ORDER BY id DESC LIMIT :size OFFSET :offset'
        );
        $stmt->bindValue(':size', $size, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $page * $size, PDO::PARAM_INT);
        $stmt->execute();
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map(fn($item) => $this->mapToProduct($item), $data);
    }

    public function countAll(): int
    {
        $stmt = $this->connection->query('SELECT COUNT(1) FROM productos');
        return (int) $stmt->fetchColumn();
    }

    public function upsert(Product $product): Product
    {
        if ($product->getId() === null) {
            $stmt = $this->connection->prepare(
                'INSERT INTO productos (name, description, price) '
                . 'VALUES (:name, :description, :price)'
            );
            $stmt->bindValue(':name', $product->getName());
            $stmt->bindValue(':description', $product->getDescription());
            $stmt->bindValue(':price', $product->getPrice());
            $stmt->execute();

            $product->setId((string) $this->connection->lastInsertId());
            return $product;
        }

        $stmt = $this->connection->prepare(
            'UPDATE productos SET name = :name, description = :description, price = :price, '
            . 'updated_at = :updated_at WHERE id = :id'
        );
        $stmt->bindValue(':id', $product->getId());
        $stmt->bindValue(':name', $product->getName());
        $stmt->bindValue(':description', $product->getDescription());
        $stmt->bindValue(':price', $product->getPrice());
        $stmt->bindValue(':updated_at', $product->getUpdatedAt()->format('Y-m-d H:i:s'));
        $stmt->execute();
        return $product;
    }

    public function delete(string $id): bool
    {
        $stmt = $this->connection->prepare('DELETE FROM productos WHERE id = :id');
        $stmt->bindValue(':id', $id);
        $stmt->execute();
        $rowCount = $stmt->rowCount();
        return $rowCount > 0;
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

    private function mapToProduct(array $data): Product
    {
        return Product::of(
            (string) $data['id'],
            $data['name'],
            $data['description'],
            (float)$data['price'],
            new \DateTime($data['created_at']),
            new \DateTime($data['updated_at'])
        );
    }
}
