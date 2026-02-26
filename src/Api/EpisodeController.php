<?php

namespace App\Api;

use App\Api\DTO\EpisodeFilter;
use App\App\AddReview\Handler;
use App\App\AddReview\ReviewInput;
use App\Infrastructure\Persistence\EpisodeRepository;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

final class EpisodeController extends AbstractController
{
    public function __construct(
        private Handler $addReviewHandler,
        private EpisodeRepository $episodeRepository,
        private PaginatorInterface $paginator,
    ) {
    }

    #[Route(path: '/api/v1/episodes/{episodeId}/review', requirements: ['episodeId' => '\d+'], methods: ['POST'])]
    public function addReview(int $episodeId, #[MapRequestPayload] ReviewInput $input): Response
    {
        $episode = $this->episodeRepository->find($episodeId);
        if ($episode === null) {
            return $this->json([
                'error' => 'Episode not found',
            ], Response::HTTP_NOT_FOUND);
        }

        $this->addReviewHandler->addReview($episode, $input);

        return $this->json('success', Response::HTTP_CREATED);
    }

    #[Route(path: '/api/v1/episodes', methods: ['GET'])]
    public function episodes(#[MapQueryString] EpisodeFilter $filter): Response
    {
        $queryBuilder = $this->episodeRepository->getQuery($filter);
        $pagination = $this->paginator->paginate(
            $queryBuilder,
            $filter->page,
            10,
        );

        return $this->json([
            'info' => [
                'total' => $pagination->getTotalItemCount(),
                'page' => $pagination->getCurrentPageNumber(),
                'pages' => (int) ceil($pagination->getTotalItemCount() / $pagination->getItemNumberPerPage()),
            ],
            'items' => $pagination->getItems(),
        ], Response::HTTP_OK, context: ['groups' => ['api']]);
    }
}
