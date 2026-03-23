<?php

namespace Modular\Movie\Tests\AddReview;

use Modular\Movie\Domain\Episode;
use Modular\Tests\Fixture\EpisodeFixture;
use Modular\Tests\WebTestCase;
use Symfony\Component\HttpFoundation\Response;

final class AddActionTest extends WebTestCase
{
    protected function getFixtures(): array
    {
        return [EpisodeFixture::class];
    }

    public function testAddReviewSuccessful(): void
    {
        $client = self::createClient();
        $episode = $this->getEntityManager()->getRepository(Episode::class)->findAll()[0];

        $client->post(
            sprintf('/api/v1/episodes/%s/review', $episode->getId()),
            [
                'author' => 'Anakin Skywalker',
                'text' => 'This is where the fun begins.',
            ],
        );

        self::assertResponseStatusCodeSame(Response::HTTP_CREATED);
    }

    public function testAddReviewWithShortAuthorName(): void
    {
        $client = self::createClient();
        $episode = $this->getEntityManager()->getRepository(Episode::class)->findAll()[0];

        $client->post(
            sprintf('/api/v1/episodes/%s/review', $episode->getId()),
            [
                'author' => 'Short',
                'text' => 'This is where the fun begins.',
            ],
        );

        self::assertResponseStatusCodeSame(Response::HTTP_UNPROCESSABLE_ENTITY);
    }
}
