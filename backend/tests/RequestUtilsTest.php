<?php

declare(strict_types=1);

namespace Tests;

use App\Exceptions\DCACException;
use App\Utils\HttpStatusCodes;
use App\Utils\RequestUtils;
use PHPUnit\Framework\TestCase;

class RequestUtilsTest extends TestCase
{
    public function testPaginationDefaults(): void
    {
        $this->assertSame(
            ['page' => 0, 'size' => 20],
            RequestUtils::getPaginationParams([])
        );
    }

    public function testPaginationParsesQueryValues(): void
    {
        $this->assertSame(
            ['page' => 2, 'size' => 10],
            RequestUtils::getPaginationParams(['page' => '2', 'size' => '10'])
        );
    }

    /**
     * @dataProvider invalidPaginationParams
     */
    public function testPaginationRejectsInvalidValues(array $query): void
    {
        try {
            RequestUtils::getPaginationParams($query);
            $this->fail('Invalid pagination values should be rejected.');
        } catch (DCACException $exception) {
            $this->assertSame(HttpStatusCodes::BAD_REQUEST, $exception->getCode());
        }
    }

    public static function invalidPaginationParams(): array
    {
        return [
            'negative page size' => [['page' => '-1']],
            'not integer page size' => [['page' => '1.5']],
            'zero page size' => [['size' => '0']],
            'oversized page size' => [['size' => '101']],
            'array as page size' => [['page' => ['1']]],
        ];
    }
}
