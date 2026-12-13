<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Services\ICurrencyRateProvider;
use App\Utils\HttpStatusCodes;

class CurrencyRateController
{
    public function __construct(
        private readonly ICurrencyRateProvider $currencyRateProvider
    ) {
    }

    public function index(): void
    {
        header('Content-Type: application/json');
        http_response_code(HttpStatusCodes::OK);
        echo json_encode([
            'currency' => 'USD',
            'rate' => $this->currencyRateProvider->getCurrencyRate('USD'),
        ]);
    }
}
