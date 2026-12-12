<?php

declare(strict_types=1);

namespace Tests;

use App\Models\Product;
use PHPUnit\Framework\TestCase;

class ProductTest extends TestCase
{
    public function testNewProductCanHaveNoIdYet(): void
    {
        $product = Product::create('Product', 'Description', 10.5);

        $this->assertNull($product->getId());
    }

    public function testSerializesAsJson(): void
    {
        $product = Product::of(
            '1',
            'Product',
            'Description',
            10.5,
            new \DateTime('2026-01-02 03:04:05'),
            new \DateTime('2026-02-03 04:05:06')
        );

        $this->assertSame(
            [
                'id' => '1',
                'name' => 'Product',
                'description' => 'Description',
                'price' => 10.5,
                'created_at' => '2026-01-02 03:04:05',
                'updated_at' => '2026-02-03 04:05:06',
            ],
            json_decode(json_encode($product, JSON_THROW_ON_ERROR), true, 512, JSON_THROW_ON_ERROR)
        );
    }
}
