<?php

namespace Modular\Infrastructure\Pagination;

final class Info
{
    public function __construct(
        public int $total,
        public int $currentPage,
        public int $pages
    ) {
    }
}
