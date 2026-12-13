<?php

declare(strict_types=1);

namespace App\Utils;

use App\Exceptions\DCACException;
use App\Models\Product;

class RequestUtils
{
    public const DEFAULT_PAGE = 0;
    public const DEFAULT_PAGE_SIZE = 20;
    public const MAX_PAGE_SIZE = 100;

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

    /**
     * @return array{page: int, size: int}
     */
    public static function getPaginationParams(array $query): array
    {
        $page = self::getQueryInteger($query, 'page', self::DEFAULT_PAGE);
        $size = self::getQueryInteger($query, 'size', self::DEFAULT_PAGE_SIZE);

        if ($page < 0) {
            throw new DCACException('El parámetro page debe ser un entero no negativo', HttpStatusCodes::BAD_REQUEST);
        }

        if ($size < 1 || $size > self::MAX_PAGE_SIZE) {
            throw new DCACException(
                'El parámetro size debe estar entre 1 y ' . self::MAX_PAGE_SIZE,
                HttpStatusCodes::BAD_REQUEST
            );
        }

        return ['page' => $page, 'size' => $size];
    }

    private static function getQueryInteger(array $query, string $key, int $default): int
    {
        if (!array_key_exists($key, $query)) {
            return $default;
        }

        if (!is_string($query[$key]) && !is_int($query[$key])) {
            throw new DCACException(
                'El parámetro ' . $key . ' debe ser un entero',
                HttpStatusCodes::BAD_REQUEST
            );
        }

        $value = filter_var($query[$key], FILTER_VALIDATE_INT);
        if ($value === false) {
            throw new DCACException(
                'El parámetro ' . $key . ' debe ser un entero',
                HttpStatusCodes::BAD_REQUEST
            );
        }

        return $value;
    }
}
