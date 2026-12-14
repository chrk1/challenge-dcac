<?php

namespace Tests;

use App\Utils\PathUtils;
use PHPUnit\Framework\TestCase;

class PathUtilsTest extends TestCase
{
    private const PATTERN = '/^\/api\/products\/([^\/]+)$/';

    public function testGetIdFromPath(): void
    {
        $pattern = self::PATTERN;
        $path = '/api/products/12345';
        $expectedId = '12345';

        $actualId = PathUtils::getIdFromPath($pattern, $path);

        $this->assertEquals($expectedId, $actualId);
    }

    public function testGetIdFromPathWithNoMatch(): void
    {
        $pattern = self::PATTERN;
        $path = '/api/other/12345';

        $actualId = PathUtils::getIdFromPath($pattern, $path);

        $this->assertNull($actualId);
    }
}