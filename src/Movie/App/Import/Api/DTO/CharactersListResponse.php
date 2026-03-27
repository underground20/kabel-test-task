<?php

namespace Modular\Movie\App\Import\Api\DTO;

use JMS\Serializer\Annotation\SerializedName;
use JMS\Serializer\Annotation\Type;

final class CharactersListResponse
{
    /** @param array<CharacterInfo> $results */
    public function __construct(
        #[Type(Info::class)]
        #[SerializedName('info')]
        public Info $info,
        #[Type('array<Modular\Movie\App\Import\Api\DTO\CharacterInfo>')]
        #[SerializedName('results')]
        public array $results = []
    ) {
    }
}
