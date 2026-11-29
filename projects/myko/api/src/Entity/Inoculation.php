<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Lychen\UtilModel\Abstract\AbstractIdOrmAndUuidApiIdentified;
use Lychen\UtilModel\Trait\CreatedAtTrait;
use Lychen\UtilModel\Trait\UpdatedAtTrait;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * The inoculation of a mushroom log: one per log in v0. It has no owner of its own: it belongs
 * to the owner of its log's zone. Creating it applies the log's `inoculate` transition, deleting
 * it `cancel_inoculation` (InoculationPostProcessor, InoculationDeleteProcessor).
 */
#[ORM\Entity]
#[ORM\HasLifecycleCallbacks]
#[UniqueEntity(fields: ['mushroomLog'], message: 'This mushroom log is already inoculated.')]
class Inoculation extends AbstractIdOrmAndUuidApiIdentified
{
    use CreatedAtTrait;
    use UpdatedAtTrait;

    public const METHODS = ['dowels', 'sawdust', 'other'];

    // Deleting a log deletes its inoculation.
    #[ORM\OneToOne(inversedBy: 'inoculation')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private MushroomLog $mushroomLog;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private Strain $strain;

    #[ORM\Column(type: Types::DATE_IMMUTABLE)]
    #[Assert\LessThanOrEqual('today', message: 'The inoculation date cannot be in the future.')]
    private \DateTimeImmutable $inoculatedAt;

    #[ORM\Column(length: 20)]
    #[Assert\Choice(choices: self::METHODS)]
    private string $method;

    #[ORM\Column(nullable: true)]
    #[Assert\Positive]
    private ?int $quantity = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $notes = null;

    public function getMushroomLog(): MushroomLog
    {
        return $this->mushroomLog;
    }

    // Also sets the log's side, so that the log in memory shows its inoculation.
    public function setMushroomLog(MushroomLog $mushroomLog): static
    {
        $this->mushroomLog = $mushroomLog;
        $mushroomLog->setInoculation($this);

        return $this;
    }

    public function getStrain(): Strain
    {
        return $this->strain;
    }

    public function setStrain(Strain $strain): static
    {
        $this->strain = $strain;

        return $this;
    }

    public function getInoculatedAt(): \DateTimeImmutable
    {
        return $this->inoculatedAt;
    }

    public function setInoculatedAt(\DateTimeImmutable $inoculatedAt): static
    {
        $this->inoculatedAt = $inoculatedAt;

        return $this;
    }

    public function getMethod(): string
    {
        return $this->method;
    }

    public function setMethod(string $method): static
    {
        $this->method = $method;

        return $this;
    }

    public function getQuantity(): ?int
    {
        return $this->quantity;
    }

    public function setQuantity(?int $quantity): static
    {
        $this->quantity = $quantity;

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
