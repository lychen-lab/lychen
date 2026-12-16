<?php

namespace App\Entity;

use App\Repository\LandTaskRepository;
use App\Security\Interface\LandAwareInterface;
use App\Workflow\LandTask\LandTaskWorkflowPlace;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;
use Lychen\UtilModel\Abstract\AbstractIdOrmAndUuidApiIdentified;
use Lychen\UtilModel\Trait\CreatedAtTrait;
use Lychen\UtilModel\Trait\UpdatedAtTrait;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * A task shared by the members of a land. Blameable keeps who created it and who changed it last;
 * Loggable keeps every change of its versioned fields, its deletion included (LogEntry).
 */
#[ORM\Entity(repositoryClass: LandTaskRepository::class)]
#[ORM\HasLifecycleCallbacks]
#[Gedmo\Loggable(logEntryClass: LogEntry::class)]
class LandTask extends AbstractIdOrmAndUuidApiIdentified implements LandAwareInterface
{
    use CreatedAtTrait;
    use UpdatedAtTrait;

    #[ORM\Column(length: 255)]
    #[Gedmo\Versioned]
    private string $title;

    #[ORM\ManyToOne(inversedBy: 'landTasks')]
    #[ORM\JoinColumn(nullable: false)]
    private Land $land;

    /**
     * Not versioned: each change would copy the whole document into the log.
     *
     * @var array|null Tiptap JSON Object
     *
     * @phpstan-var array<string, mixed>|null
     */
    #[ORM\Column(type: Types::JSON, nullable: true)]
    private ?array $content = null;

    #[ORM\Column(type: Types::DATETIME_UTC_MUTABLE, nullable: true)]
    #[Assert\GreaterThanOrEqual(propertyPath: 'startDate')]
    #[Gedmo\Versioned]
    private ?\DateTimeInterface $dueDate = null;

    #[ORM\Column(type: Types::DATETIME_UTC_MUTABLE, nullable: true)]
    #[Gedmo\Versioned]
    private ?\DateTimeInterface $startDate = null;

    #[ORM\ManyToOne(inversedBy: 'landTasks')]
    #[Gedmo\Versioned]
    private ?LandArea $landArea = null;

    #[ORM\Column(length: 255)]
    #[Gedmo\Versioned]
    private string $state = LandTaskWorkflowPlace::TO_BE_DONE;

    // Blameable sets both, so they have no setter. Null when no person acted: a land's API key,
    // a command, a message handler, or a person deleted since.
    #[ORM\ManyToOne]
    #[ORM\JoinColumn(onDelete: 'SET NULL')]
    #[Gedmo\Blameable(on: 'create')]
    private ?Person $createdBy = null;

    // Set on creation too, unlike updatedAt.
    #[ORM\ManyToOne]
    #[ORM\JoinColumn(onDelete: 'SET NULL')]
    #[Gedmo\Blameable(on: 'update')]
    private ?Person $updatedBy = null;

    public function getTitle(): ?string
    {
        return $this->title ?? null;
    }

    public function setTitle(string $title): static
    {
        $this->title = $title;

        return $this;
    }

    public function getLand(): ?Land
    {
        return $this->land ?? null;
    }

    public function setLand(?Land $land): static
    {
        // Null (from Land::removeLandTask()) leaves it unset, as Doctrine does for a NOT NULL column.
        if (null === $land) {
            unset($this->land);
        } else {
            $this->land = $land;
        }

        return $this;
    }

    /**
     * @phpstan-return array<string, mixed>|null
     */
    public function getContent(): ?array
    {
        return $this->content;
    }

    /**
     * @phpstan-param array<string, mixed>|null $content
     */
    public function setContent(?array $content): static
    {
        $this->content = $content;

        return $this;
    }

    public function getDueDate(): ?\DateTimeInterface
    {
        return $this->dueDate;
    }

    public function setDueDate(?\DateTimeInterface $dueDate): static
    {
        $this->dueDate = $dueDate;

        return $this;
    }

    public function getStartDate(): ?\DateTimeInterface
    {
        return $this->startDate;
    }

    public function setStartDate(?\DateTimeInterface $startDate): static
    {
        $this->startDate = $startDate;

        return $this;
    }

    public function getLandArea(): ?LandArea
    {
        return $this->landArea;
    }

    public function setLandArea(?LandArea $landArea): static
    {
        $this->landArea = $landArea;

        return $this;
    }

    public function getState(): ?string
    {
        return $this->state;
    }

    public function setState(string $state): static
    {
        $this->state = $state;

        return $this;
    }

    public function getCreatedBy(): ?Person
    {
        return $this->createdBy;
    }

    public function getUpdatedBy(): ?Person
    {
        return $this->updatedBy;
    }
}
