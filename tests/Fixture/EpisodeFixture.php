<?php

namespace App\Tests\Fixture;

use App\Domain\Episode;
use App\Infrastructure\Uuid\Id;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

final class EpisodeFixture extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $episode = new Episode(
            id: new Id(),
            title: 'The Phantom Menace',
            season: 1,
            series: 1,
            releaseDate: new \DateTimeImmutable(),
        );

        $manager->persist($episode);
        $manager->flush();
    }
}
