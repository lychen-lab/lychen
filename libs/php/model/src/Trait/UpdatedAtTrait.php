<?php

namespace Lychen\UtilModel\Trait;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;

/**
 * When the entity last changed, its creation included. This library's TimestampableListener, which
 * the API must register (config/services.php), sets it unless the same flush already gives it a date.
 * The listener only sees what goes through Doctrine's unit of work: a migration that inserts
 * rows, or a DQL UPDATE, has to set it itself.
 *
 * It does not tell whether the entity ever changed, not even compared with createdAt: the
 * listener reads the clock once per field, so the two can differ by a second on creation.
 */
trait UpdatedAtTrait
{
    #[ORM\Column(type: Types::DATETIME_UTC_MUTABLE, nullable: true)]
    #[Gedmo\Timestampable(on: 'update')]
    protected ?\DateTimeInterface $updatedAt = null;

    public function getUpdatedAt(): ?\DateTimeInterface
    {
        return $this->updatedAt;
    }

    public function setUpdatedAt(\DateTimeInterface $updatedAt): static
    {
        $this->updatedAt = $updatedAt;

        return $this;
    }
}
