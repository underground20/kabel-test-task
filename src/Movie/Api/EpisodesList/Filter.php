<?php

namespace Modular\Movie\Api\EpisodesList;

use Symfony\Component\Validator\Constraints as Assert;

final readonly class Filter
{
    public function __construct(
        #[Assert\Type('int')]
        #[Assert\GreaterThanOrEqual(1)]
        public ?int $season = null,
        #[Assert\Type(\DateTimeInterface::class)]
        public ?\DateTimeImmutable $dateFrom = null,
        #[Assert\Type(\DateTimeInterface::class)]
        public ?\DateTimeImmutable $dateTo = null,
        #[Assert\Type('int')]
        #[Assert\GreaterThanOrEqual(1)]
        public int $page = 1
    ) {
    }
}
