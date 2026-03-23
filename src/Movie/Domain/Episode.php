<?php

namespace Modular\Movie\Domain;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Modular\Infrastructure\Uuid\Id;
use Modular\Movie\Infrastructure\Persistence\EpisodeRepository;

#[ORM\Entity(repositoryClass: EpisodeRepository::class)]
#[ORM\Table(name: 'episodes')]
class Episode
{
    #[ORM\Id]
    #[ORM\Column(type: 'uuid_binary')]
    private Id $id;

    #[ORM\Column(type: Types::STRING, length: 200)]
    private string $title;

    #[ORM\Column(type: Types::DATE_IMMUTABLE)]
    private \DateTimeInterface $releaseDate;

    #[ORM\Column(type: Types::SMALLINT)]
    private int $season;

    #[ORM\Column(type: Types::SMALLINT)]
    private int $series;

    /**
     * @var Collection<int, Review>
     */
    #[ORM\OneToMany(targetEntity: Review::class, mappedBy: 'episode', cascade: ['persist', 'remove'])]
    private Collection $reviews;

    /**
     * @var Collection<int, Character>
     */
    #[ORM\ManyToMany(targetEntity: Character::class, cascade: ['persist', 'remove'])]
    private Collection $characters;

    public function __construct(Id $id, string $title, int $season, int $series, \DateTimeImmutable $releaseDate)
    {
        $this->id = $id;
        $this->title = $title;
        $this->season = $season;
        $this->series = $series;
        $this->releaseDate = $releaseDate;
        $this->reviews = new ArrayCollection();
        $this->characters = new ArrayCollection();
    }

    public function getId(): Id
    {
        return $this->id;
    }

    public function addCharacter(Character $character): void
    {
        if (!$this->characters->contains($character)) {
            $this->characters->add($character);
        }
    }

    public function addReview(string $author, string $text, int $rating, \DateTimeImmutable $publicationDate = new \DateTimeImmutable()): void
    {
        $review = new Review($author, $text, $rating, $this, $publicationDate);
        if (!$this->reviews->contains($review)) {
            $this->reviews->add($review);
        }
    }
}
