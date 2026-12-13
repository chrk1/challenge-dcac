<?php

declare(strict_types=1);

namespace App\Services;

use App\Exceptions\DCACException;
use App\Utils\HttpStatusCodes;

class CurrencyRateProvider implements ICurrencyRateProvider
{
    public function getCurrencyRate(string $currencyCode): float
    {
        if (strtoupper(trim($currencyCode)) !== 'USD') {
            throw new DCACException(
                'Moneda no soportada',
                HttpStatusCodes::BAD_REQUEST
            );
        }

        $value = $_ENV['PRECIO_USD'] ?? getenv('PRECIO_USD');

        if ($value === false || $value === null || !is_numeric($value)) {
            throw new DCACException(
                'PRECIO_USD no está configurado correctamente',
                HttpStatusCodes::INTERNAL_SERVER_ERROR
            );
        }

        $rate = (float) $value;
        if ($rate <= 0) {
            throw new DCACException(
                'PRECIO_USD no está configurado correctamente',
                HttpStatusCodes::INTERNAL_SERVER_ERROR
            );
        }

        return $rate;
    }
}
