<?php

declare(strict_types=1);

namespace App\Utils;

class PathUtils
{
    public static function getIdFromPath(string $pattern, string $path): ?string
    {
        if (preg_match($pattern, $path, $matches)) {
            return rawurldecode($matches[1]);
        }
        return null;
    }
}
