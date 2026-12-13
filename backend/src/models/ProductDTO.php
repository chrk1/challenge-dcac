<?php

declare(strict_types=1);

namespace App\Models;

class ProductDTO implements \JsonSerializable
{
    private ?string $id;
    private string $name;
    private string $description;
    private float $price;
    private float $priceUSD;
    private \DateTime $createdAt;
    private \DateTime $updatedAt;

    private function __construct(
        ?string $id,
        string $name,
        string $description,
        float $price,
        float $priceUSD,
        \DateTime $createdAt,
        \DateTime $updatedAt
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->description = $description;
        $this->price = $price;
        $this->priceUSD = $priceUSD;
        $this->createdAt = $createdAt;
        $this->updatedAt = $updatedAt;
    }

    public static function fromProduct(Product $product, float $currencyRate): self
    {
        if ($currencyRate <= 0) {
            throw new \InvalidArgumentException('La cotización debe ser mayor que cero');
        }

        $priceUSD = round($product->getPrice() / $currencyRate, 2);

        return new self(
            $product->getId(),
            $product->getName(),
            $product->getDescription(),
            $product->getPrice(),
            $priceUSD,
            $product->getCreatedAt(),
            $product->getUpdatedAt()
        );
    }

    public function getId(): ?string
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function getPriceUSD(): float
    {
        return $this->priceUSD;
    }

    public function getCreatedAt(): \DateTime
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): \DateTime
    {
        return $this->updatedAt;
    }

    public function jsonSerialize(): array
    {
        return [
            'id' => $this->getId(),
            'name' => $this->getName(),
            'description' => $this->getDescription(),
            'price' => $this->price,
            'priceUSD' => $this->priceUSD,
            'created_at' => $this->getCreatedAt()->format('Y-m-d H:i:s'),
            'updated_at' => $this->getUpdatedAt()->format('Y-m-d H:i:s'),
        ];
    }
}
