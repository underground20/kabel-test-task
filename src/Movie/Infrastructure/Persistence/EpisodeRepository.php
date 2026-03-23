<?php

namespace Modular\Movie\Infrastructure\Persistence;

use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Modular\Movie\Domain\Episode;

/** @template-extends ServiceEntityRepository<Episode> */
final class EpisodeRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Episode::class);
    }

    public function findOneById(string $id): ?Episode
    {
        return $this->find($id);
    }
}
