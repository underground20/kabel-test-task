<?php

namespace Modular\Tests;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\Executor\ORMExecutor;
use Doctrine\Common\DataFixtures\Loader;
use Doctrine\Common\DataFixtures\Purger\ORMPurger;
use Doctrine\ORM\EntityManagerInterface;
use Faker\Factory;
use Faker\Generator;

class WebTestCase extends \Symfony\Bundle\FrameworkBundle\Test\WebTestCase
{
    protected ?Generator $faker = null {
        get {
            if ($this->faker === null) {
                $this->faker = Factory::create();
            }

            return $this->faker;
        }
    }

    /** @return array<class-string<Fixture>> */
    protected function getFixtures(): array
    {
        return [];
    }

    /**
     * @param array<string, mixed> $options
     * @param array<string, mixed> $server
     */
    protected static function createClient(array $options = [], array $server = []): TestClient
    {
        $kernel = static::bootKernel($options);

        $client = new TestClient($kernel, $server);
        static::getClient($client);

        return $client;
    }

    protected function setUp(): void
    {
        $this->loadFixtures();
        parent::setUp();
    }

    protected function getEntityManager(): EntityManagerInterface
    {
        // @phpstan-ignore return.type
        return self::getContainer()->get(EntityManagerInterface::class);
    }

    protected function loadFixtures(): void
    {
        if (empty($this->getFixtures())) {
            return;
        }

        $loader = new Loader();
        foreach ($this->getFixtures() as $fixtureClass) {
            $fixture = new $fixtureClass();
            $loader->addFixture($fixture);
        }

        $em = $this->getEntityManager();
        $purger = new ORMPurger($em);
        $executor = new ORMExecutor($em, $purger);

        $executor->execute($loader->getFixtures());
    }
}
