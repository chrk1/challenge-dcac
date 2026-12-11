<?php

declare(strict_types=1);

namespace App\Models;

class Product implements \JsonSerializable
{
    private string $id;
    private string $name;
    private string $description;
    private float $price;
    private \DateTime $created_at;
    private \DateTime $updated_at;

    private function __construct(
        ?string $id = null,
        string $name,
        string $description,
        float $price,
        ?\DateTime $created_at = null,
        ?\DateTime $updated_at = null
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->description = $description;
        $this->price = $price;
        $this->created_at = $created_at ?? new \DateTime();
        $this->updated_at = $updated_at ?? new \DateTime();
    }

    public static function create(string $name, string $description, float $price): self
    {
        return new Product(null, $name, $description, $price, null, null);
    }

    public static function of(
        string $id,
        string $name,
        string $description,
        float $price,
        \DateTime $created_at,
        \DateTime $updated_at
    ) {
        return new Product($id, $name, $description, $price, $created_at, $updated_at);
    }

    public function getId(): string
    {
        return $this->id;
    }
    public function setId(string $id): void
    {
        $this->id = $id;
    }
    public function getName(): string
    {
        return $this->name;
    }
    public function setName($name): void
    {
        $this->name = $name;
    }

    public function getDescription(): string
    {
        return $this->description;
    }
    public function setDescription(string $description): void
    {
        $this->description = $description;
    }
    public function getPrice(): float
    {
        return $this->price;
    }
    public function setPrice(float $price): void
    {
        $this->price = $price;
    }
    public function getCreatedAt(): \DateTime
    {
        return $this->created_at;
    }
    public function setCreatedAt(\DateTime $created_at): void
    {
        $this->created_at = $created_at;
    }
    public function getUpdatedAt(): \DateTime
    {
        return $this->updated_at;
    }
    public function setUpdatedAt(\DateTime $updated_at): void
    {
        $this->updated_at = $updated_at;
    }

    public function __tostring(): string
    {
        return json_encode([
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'price' => $this->price,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ]);
    }

    public function jsonSerialize(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'price' => $this->price,
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at->format('Y-m-d H:i:s'),
        ];
    }
}
