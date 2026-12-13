<?php

declare(strict_types=1);

namespace Tests;

use App\Exceptions\DCACException;
use App\Models\Pagination;
use App\Models\Product;
use App\Repository\IProductRepository;
use App\Services\ProductService;
use App\Services\ICurrencyRateProvider;
use App\Utils\HttpStatusCodes;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;

class ProductServiceTest extends TestCase
{
    public function testGetPageReturnsProductsAndPaginationMetadata(): void
    {
        /** @var IProductRepository&MockObject $repository */
        $repository = $this->createMock(IProductRepository::class);
        $repository->expects($this->once())
            ->method('findPage')
            ->with(2, 20)
            ->willReturn([]);
        $repository->expects($this->once())
            ->method('countAll')
            ->willReturn(20);

        $result = (new ProductService($repository))->getPage(2, 20);

        $this->assertSame([], $result['data']);
        $this->assertSame(
            ['page' => 2, 'size' => 20, 'total' => 20, 'totalPages' => 1],
            json_decode(json_encode($result['pagination'], JSON_THROW_ON_ERROR), true, 512, JSON_THROW_ON_ERROR)
        );
        $this->assertInstanceOf(Pagination::class, $result['pagination']);
    }

    public function testGetByIdWhenBadId(): void
    {
        /** @var IProductRepository&MockObject $repository */
        $repository = $this->createMock(IProductRepository::class);
        $repository->expects($this->never())->method('findById');

        $service = new ProductService($repository);

        $this->expectException(DCACException::class);
        $this->expectExceptionCode(HttpStatusCodes::BAD_REQUEST);

        $service->getById('not-a-number');
    }

    public function testGetPageConvertsArsPricesToUsdUsingCurrencyRate(): void
    {
        /** @var IProductRepository&MockObject $repository */
        $repository = $this->createMock(IProductRepository::class);
        $repository->expects($this->once())
            ->method('findPage')
            ->willReturn([
                Product::of(
                    '1',
                    'Product',
                    'Description',
                    15000.0,
                    new \DateTime(),
                    new \DateTime()
                ),
            ]);
        $repository->expects($this->once())
            ->method('countAll')
            ->willReturn(1);

        /** @var ICurrencyRateProvider&MockObject $currencyRateProvider */
        $currencyRateProvider = $this->createMock(ICurrencyRateProvider::class);
        $currencyRateProvider->expects($this->once())
            ->method('getCurrencyRate')
            ->with('USD')
            ->willReturn(1500.0);

        $result = (new ProductService($repository, $currencyRateProvider))->getPage(0, 20);

        $this->assertSame(15000.0, $result['data'][0]->getPrice());
        $this->assertSame(10.00, $result['data'][0]->getPriceUSD());
    }

}
