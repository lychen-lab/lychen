<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Lychen\UtilModel\Abstract\AbstractIdOrmAndUuidApiIdentified;
use Lychen\UtilModel\Trait\CreatedAtTrait;
use Lychen\UtilModel\Trait\UpdatedAtTrait;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * An entry of a mushroom log's journal. It has no owner of its own: it belongs to the owner of
 * its log's zone. A `state_change` entry is written by the API when the log changes state, never
 * from an input: it is not among the kinds a person can set, so the validation of the entity
 * also refuses any change to one.
 */
#[ORM\Entity]
#[ORM\HasLifecycleCallbacks]
class JournalEntry extends AbstractIdOrmAndUuidApiIdentified
{
    use CreatedAtTrait;
    use UpdatedAtTrait;

    public const STATE_CHANGE = 'state_change';

    public const WRITABLE_KINDS = ['note', 'observation', 'soaking', 'watering', 'moving', 'treatment', 'other'];

    // Deleting a log deletes its journal.
    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private MushroomLog $mushroomLog;

    // An instant: the offset a client sends places it, and is not kept (a naive column would keep
    // the wall clock and lose the offset).
    #[ORM\Column(type: Types::DATETIMETZ_IMMUTABLE)]
    private \DateTimeImmutable $occurredAt;

    #[ORM\Column(length: 20)]
    #[Assert\Choice(choices: self::WRITABLE_KINDS, message: 'This kind cannot be written through the API.')]
    private string $kind;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Assert\When(expression: 'this.getKind() in ["note", "observation"]', constraints: [new Assert\NotBlank(normalizer: 'trim')])]
    private ?string $text = null;

    public function getMushroomLog(): MushroomLog
    {
        return $this->mushroomLog;
    }

    public function setMushroomLog(MushroomLog $mushroomLog): static
    {
        $this->mushroomLog = $mushroomLog;

        return $this;
    }

    public function getOccurredAt(): \DateTimeImmutable
    {
        return $this->occurredAt;
    }

    public function setOccurredAt(\DateTimeImmutable $occurredAt): static
    {
        $this->occurredAt = $occurredAt;

        return $this;
    }

    public function getKind(): string
    {
        return $this->kind;
    }

    public function setKind(string $kind): static
    {
        $this->kind = $kind;

        return $this;
    }

    public function getText(): ?string
    {
        return $this->text;
    }

    public function setText(?string $text): static
    {
        $this->text = $text;

        return $this;
    }
}
