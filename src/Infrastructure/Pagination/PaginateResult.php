<?php

namespace App\Infrastructure\Pagination;

final class PaginateResult
{
    public function __construct(
        public Info $info,
        public array $items,
    ) {
    }
}
