<?php

namespace App\Infrastructure\Pagination;

final class PaginateResult
{
    /** @param array<mixed> $items */
    public function __construct(
        public Info $info,
        public array $items,
    ) {
    }
}
