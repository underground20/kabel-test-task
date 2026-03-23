<?php

namespace Modular\Movie\Api\AddReview;

use Modular\Movie\App\AddReview\Handler;
use Modular\Movie\App\AddReview\ReviewInput;
use Modular\Movie\Infrastructure\Persistence\EpisodeRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

final class AddAction extends AbstractController
{
    public function __construct(
        private readonly Handler $addReviewHandler,
        private readonly EpisodeRepository $episodeRepository,
    ) {
    }

    #[Route(
        path: '/api/v1/episodes/{episodeId}/review',
        name: 'add_episode_review',
        requirements: ['episodeId' => '[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}'],
        methods: ['POST'],
    )]
    public function __invoke(string $episodeId, #[MapRequestPayload] ReviewInput $input): Response
    {
        $episode = $this->episodeRepository->findOneById($episodeId);
        if ($episode === null) {
            return $this->json([
                'error' => 'Episode not found',
            ], Response::HTTP_NOT_FOUND);
        }

        $this->addReviewHandler->addReview($episode, $input);

        return $this->json('success', Response::HTTP_CREATED);
    }
}
