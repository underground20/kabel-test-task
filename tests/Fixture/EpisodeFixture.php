<?php

namespace Modular\Tests\Fixture;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Modular\Infrastructure\Uuid\Id;
use Modular\Movie\Domain\Episode;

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
