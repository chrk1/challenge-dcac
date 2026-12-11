<?php

declare(strict_types=1);

namespace Tests;

use App\Exceptions\DCACException;
use App\Repository\IProductRepository;
use App\Services\ProductService;
use App\Utils\HttpStatusCodes;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;

class ProductServiceTest extends TestCase
{
    public function testGetByIdRejectsNonNumericId(): void
    {
        /** @var IProductRepository&MockObject $repository */
        $repository = $this->createMock(IProductRepository::class);
        $repository->expects($this->never())->method('findById');

        $service = new ProductService($repository);

        $this->expectException(DCACException::class);
        $this->expectExceptionCode(HttpStatusCodes::BAD_REQUEST);

        $service->getById('not-a-number');
    }
}
