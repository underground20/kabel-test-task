<?php

namespace Modular\Movie\Api\EpisodesList;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\Routing\Attribute\Route;

final class ListAction extends AbstractController
{
    public function __construct(private readonly GetListQuery $query)
    {
    }

    #[Route(path: '/api/v1/episodes', name: 'episodes', methods: ['GET'])]
    public function __invoke(#[MapQueryString] Filter $filter): Response
    {
        return $this->json($this->query->execute($filter), Response::HTTP_OK);
    }
}
