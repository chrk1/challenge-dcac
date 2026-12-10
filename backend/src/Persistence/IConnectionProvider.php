<?php

declare(strict_types=1);

namespace App\Persistence;

use PDO;

interface IConnectionProvider
{
    public function getConnection(): PDO;
}
