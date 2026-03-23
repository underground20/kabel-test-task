<?php

namespace Modular\Movie\Domain;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'reviews')]
class Review
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private int $id;

    #[ORM\Column(type: Types::STRING, length: 150)]
    private string $author;

    #[ORM\Column(type: Types::TEXT)]
    private string $text;

    #[ORM\Column(type: Types::DATE_IMMUTABLE)]
    private \DateTimeInterface $publicationDate;

    #[ORM\Column(type: Types::SMALLINT)]
    private int $rating;

    #[ORM\ManyToOne(targetEntity: Episode::class, inversedBy: 'reviews')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Episode $episode = null;

    public function __construct(string $author, string $text, int $rating, Episode $episode, \DateTimeImmutable $publicationDate = new \DateTimeImmutable())
    {
        $this->author = $author;
        $this->text = $text;
        $this->publicationDate = $publicationDate;
        $this->rating = $rating;
        $this->episode = $episode;
    }

    public function getId(): int
    {
        return $this->id;
    }
}
