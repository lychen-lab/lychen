<?php

namespace Lychen\UtilModel\Trait;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;

/**
 * When the entity was created, set by this library's TimestampableListener unless it already
 * has a date. The API must register that listener (config/services.php): the column is NOT NULL,
 * so every insert fails without it.
 */
trait CreatedAtTrait
{
    #[ORM\Column(type: Types::DATETIME_UTC_IMMUTABLE)]
    #[Gedmo\Timestampable(on: 'create')]
    protected \DateTimeImmutable $createdAt;

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;

        return $this;
    }
}
