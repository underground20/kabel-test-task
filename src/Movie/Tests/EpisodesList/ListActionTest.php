<?php

namespace Modular\Movie\Tests\EpisodesList;

use Modular\Infrastructure\Uuid\Id;
use Modular\Movie\Domain\Episode;
use Modular\Tests\WebTestCase;

final class ListActionTest extends WebTestCase
{
    public function testGetEmptyList(): void
    {
        $client = self::createClient();

        $response = $client->get('/api/v1/episodes');
        self::assertResponseIsSuccessful();

        $data = json_decode($response->getContent(), true, 512, JSON_THROW_ON_ERROR);
        $info = $data['info'];

        $this->assertPaginateResult($info, 0, 0);
        self::assertCount(0, $data['items']);
    }

    public function testGetList(): void
    {
        $this->createEpisodes(2);

        $client = self::createClient();

        $response = $client->get('/api/v1/episodes');
        self::assertResponseIsSuccessful();

        $data = json_decode($response->getContent(), true, 512, JSON_THROW_ON_ERROR);
        $info = $data['info'];

        $this->assertPaginateResult($info, 4, 1);
        self::assertCount(4, $data['items']);
    }

    public function testGetListWihPage(): void
    {
        $this->createEpisodes(20);

        $client = self::createClient();

        $response = $client->get('/api/v1/episodes?page=3');
        self::assertResponseIsSuccessful();

        $data = json_decode($response->getContent(), true, 512, JSON_THROW_ON_ERROR);
        $info = $data['info'];

        $this->assertPaginateResult($info, 40, 4);
        self::assertCount(11, $data['items'], 'На странице максимум 11 записей');
    }

    public function testGetListWihFilter(): void
    {
        $this->createEpisodes(10);

        $client = self::createClient();

        $response = $client->get('/api/v1/episodes?season=1');
        self::assertResponseIsSuccessful();

        $data = json_decode($response->getContent(), true, 512, JSON_THROW_ON_ERROR);
        $info = $data['info'];

        $this->assertPaginateResult($info, 10, 1);
        $item = $data['items'][0];
        self::assertSame(1, (int) $item['season']);
    }

    private function createEpisodes(int $count): void
    {
        $em = $this->getEntityManager();
        for ($i = 1; $i <= $count; $i++) {
            $episode = new Episode(
                new Id(),
                $this->faker->title,
                1,
                $i,
                \DateTimeImmutable::createFromMutable($this->faker->dateTime()),
            );

            $em->persist($episode);
        }

        for ($i = 1; $i <= $count; $i++) {
            $episode = new Episode(
                new Id(),
                $this->faker->title,
                2,
                $i,
                \DateTimeImmutable::createFromMutable($this->faker->dateTime()),
            );

            $em->persist($episode);
        }

        $em->flush();
    }

    private function assertPaginateResult(array $info, int $expectedTotal, int $expectedPagesCount): void
    {
        self::assertSame($expectedTotal, $info['total']);
        self::assertSame($expectedPagesCount, $info['pages']);
    }
}
