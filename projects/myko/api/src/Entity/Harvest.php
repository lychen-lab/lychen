<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Lychen\UtilModel\Abstract\AbstractIdOrmAndUuidApiIdentified;
use Lychen\UtilModel\Trait\CreatedAtTrait;
use Lychen\UtilModel\Trait\UpdatedAtTrait;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * A harvest of a mushroom log: a day, a weight in grams, notes. It has no owner of its own: it
 * belongs to the owner of its log's zone. Creating one on an incubating log moves it to fruiting
 * (HarvestPostProcessor).
 */
#[ORM\Entity]
#[ORM\HasLifecycleCallbacks]
class Harvest extends AbstractIdOrmAndUuidApiIdentified
{
    use CreatedAtTrait;
    use UpdatedAtTrait;

    // Deleting a log deletes its harvests.
    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private MushroomLog $mushroomLog;

    #[ORM\Column(type: Types::DATE_IMMUTABLE)]
    #[Assert\LessThanOrEqual('today', message: 'The harvest date cannot be in the future.')]
    private \DateTimeImmutable $harvestedAt;

    // Up to a tonne: more is a typing mistake, and would overflow the column.
    #[ORM\Column]
    #[Assert\Range(min: 1, max: 1_000_000)]
    private int $weightGrams;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $notes = null;

    public function getMushroomLog(): MushroomLog
    {
        return $this->mushroomLog;
    }

    public function setMushroomLog(MushroomLog $mushroomLog): static
    {
        $this->mushroomLog = $mushroomLog;

        return $this;
    }

    public function getHarvestedAt(): \DateTimeImmutable
    {
        return $this->harvestedAt;
    }

    public function setHarvestedAt(\DateTimeImmutable $harvestedAt): static
    {
        $this->harvestedAt = $harvestedAt;

        return $this;
    }

    public function getWeightGrams(): int
    {
        return $this->weightGrams;
    }

    public function setWeightGrams(int $weightGrams): static
    {
        $this->weightGrams = $weightGrams;

        return $this;
    }

    public function getNotes(): ?string
    {
        return $this->notes;
    }

    public function setNotes(?string $notes): static
    {
        $this->notes = $notes;

        return $this;
    }
}
