<?php

declare(strict_types=1);

namespace App\Utils;

use App\Exceptions\DCACException;
use App\Models\Product;

class RequestUtils
{
    public static function getRequestProduct(mixed $input): Product
    {
        if (
            !is_array($input)
            || !isset($input['name'], $input['description'], $input['price'])
            || !is_string($input['name'])
            || !is_string($input['description'])
            || !is_numeric($input['price'])
        ) {
            throw new DCACException('Datos de producto inválidos', HttpStatusCodes::BAD_REQUEST);
        }

        return Product::create(
            $input['name'],
            $input['description'],
            (float)$input['price']
        );
    }
}
