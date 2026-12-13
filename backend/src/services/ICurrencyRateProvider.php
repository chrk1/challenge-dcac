<?php

declare(strict_types=1);

namespace App\Services;

interface ICurrencyRateProvider
{
    public function getCurrencyRate(string $currencyCode): float;
}
