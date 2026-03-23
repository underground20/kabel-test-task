<?php

namespace Modular\Infrastructure\Doctrine\DBAL;

use Doctrine\DBAL\Platforms\AbstractPlatform;
use Doctrine\DBAL\Types\Type;
use Modular\Infrastructure\Uuid\Id;
use Ramsey\Uuid\Uuid;

final class IdType extends Type
{
    public const NAME = 'uuid_binary';

    public function getName(): string
    {
        return self::NAME;
    }

    public function getSQLDeclaration(array $column, AbstractPlatform $platform): string
    {
        return $platform->getBinaryTypeDeclarationSQL([
            'length' => 16,
            'fixed' => true,
        ]);
    }

    public function convertToPHPValue($value, AbstractPlatform $platform): ?Id
    {
        if ($value === null || $value instanceof Id) {
            return $value;
        }

        return new Id(Uuid::fromString((string)$value));
    }

    public function convertToDatabaseValue($value, AbstractPlatform $platform): ?string
    {
        if ($value instanceof Id) {
            return $value->toString();
        }

        if ($value === null || $value === '') {
            return null;
        }

        throw new \InvalidArgumentException(
            'Expected instance of Id, got ' . get_class($value)
        );
    }
}
