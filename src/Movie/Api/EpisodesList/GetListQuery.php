<?php

namespace Modular\Movie\Api\EpisodesList;

use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Query\QueryBuilder;
use Modular\Infrastructure\Pagination\Info;
use Modular\Infrastructure\Pagination\PaginateResult;

final readonly class GetListQuery
{
    public function __construct(private Connection $connection)
    {
    }

    public function execute(Filter $filter, int $limit = 11): PaginateResult
    {
        $offset = ($filter->page - 1) * $limit;
        $qb = $this->connection
            ->createQueryBuilder()
            ->select(
                'e.id',
                'e.title',
                'e.release_date',
                'e.season',
                'e.series',
            )
            ->from('episodes', 'e')
            ->setFirstResult($offset)
            ->setMaxResults($limit)
        ;

        $this->addFilter($filter, $qb);

        $items = $qb->executeQuery()->fetchAllAssociative();
        $episodesCount = $this->getEpisodesCount($filter);

        return new PaginateResult(
            new Info(
                $episodesCount,
                $filter->page,
                (int) ceil($episodesCount / $limit),
            ),
            $items,
        );
    }

    private function addFilter(Filter $filter, QueryBuilder $qb): void
    {
        if ($filter->season !== null) {
            $qb
                ->andWhere('e.season = :season')
                ->setParameter('season', $filter->season)
            ;
        }

        if ($filter->dateFrom !== null) {
            $qb
                ->andWhere('e.release_date >= :dateFrom')
                ->setParameter('dateFrom', $filter->dateFrom)
            ;
        }

        if ($filter->dateTo !== null) {
            $qb
                ->andWhere('e.release_date <= :dateTo')
                ->setParameter('dateTo', $filter->dateTo)
            ;
        }
    }

    private function getEpisodesCount(Filter $filter): int
    {
        $qb = $this
            ->connection->createQueryBuilder()
            ->select('COUNT(e.id)')
            ->from('episodes', 'e')
        ;

        $this->addFilter($filter, $qb);

        return (int) $qb->executeQuery()->fetchOne();
    }
}
