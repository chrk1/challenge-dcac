<?php

declare(strict_types=1);

namespace App\Models;

final class Pagination implements \JsonSerializable
{
    private function __construct(
        private readonly int $page,
        private readonly int $size,
        private readonly int $count,
        private readonly int $totalPages
    ) {
        if ($page < 0 || $size < 1 || $count < 0 || $totalPages < 0) {
            throw new \InvalidArgumentException('Los valores de paginación deben ser válidos');
        }
    }

    public static function create(int $page, int $size, int $count, int $totalPages): self
    {
        return new self($page, $size, $count, $totalPages);
    }

    public function jsonSerialize(): array
    {
        return [
            'page' => $this->page,
            'size' => $this->size,
            'total' => $this->count,
            'totalPages' => $this->totalPages,
        ];
    }
}
