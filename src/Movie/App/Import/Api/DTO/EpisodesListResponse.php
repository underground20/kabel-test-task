<?php

namespace Modular\Movie\App\Import\Api\DTO;

use JMS\Serializer\Annotation\SerializedName;
use JMS\Serializer\Annotation\Type;

final class EpisodesListResponse
{
    /** @param array<EpisodeInfo> $results */
    public function __construct(
        #[Type(Info::class)]
        #[SerializedName('info')]
        public Info $info,
        #[Type('array<Modular\Movie\App\Import\Api\DTO\EpisodeInfo>')]
        #[SerializedName('results')]
        public array $results = []
    ) {
    }
}
