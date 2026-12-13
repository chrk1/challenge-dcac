<?php

declare(strict_types=1);

namespace Tests;

use App\Services\CurrencyRateProvider;
use PHPUnit\Framework\TestCase;

class CurrencyRateProviderTest extends TestCase
{
    public function testCurrencyRateProviderReadsPrecioUsd(): void
    {
        $_ENV['PRECIO_USD'] = '1500';

        $provider = new CurrencyRateProvider();

        $this->assertSame(1500.0, $provider->getCurrencyRate('USD'));

        unset($_ENV['PRECIO_USD']);
    }
}
