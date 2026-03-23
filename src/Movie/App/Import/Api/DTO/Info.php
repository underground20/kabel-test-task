<?php

namespace Modular\Movie\App\Import\Api\DTO;

use JMS\Serializer\Annotation\Type;

class Info
{
    public function __construct(
        #[Type('integer')]
        public int $count = 0,
        #[Type('integer')]
        public int $pages = 0,
        #[Type('string')]
        public ?string $next = null,
        #[Type('string')]
        public ?string $prev = null
    ) {
    }
}
