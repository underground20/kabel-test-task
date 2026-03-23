<?php

namespace Modular\Movie\Domain;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Modular\Infrastructure\Uuid\Id;

#[ORM\Entity]
#[ORM\Table(name: 'characters')]
class Character
{
    #[ORM\Id]
    #[ORM\Column(type: 'uuid_binary')]
    private Id $id;

    #[ORM\Column(type: Types::STRING, length: 150)]
    private string $name;

    #[ORM\Column(type: Types::ENUM, enumType: Gender::class)]
    private Gender $gender;

    #[ORM\Column(type: Types::ENUM, enumType: CharacterStatus::class)]
    private CharacterStatus $status;

    #[ORM\Column(type: Types::STRING, length: 255, nullable: true)]
    private ?string $url;

    public function __construct(Id $id, string $name, Gender $gender, CharacterStatus $characterStatus, ?string $url)
    {
        $this->id = $id;
        $this->name = $name;
        $this->gender = $gender;
        $this->status = $characterStatus;
        $this->url = $url;
    }

    public function getId(): Id
    {
        return $this->id;
    }
}
