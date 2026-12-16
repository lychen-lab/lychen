<?php

namespace App\Entity;

use App\Constant\GardeningLevel;
use App\Constant\LandInteractionMode;
use App\Entity\Interface\StatePersonInterface;
use App\Repository\LandRequestRepository;
use App\Validator\UniqueStatePerPerson;
use App\Workflow\LandRequest\LandRequestWorkflowPlace;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Lychen\UtilModel\Abstract\AbstractIdOrmAndUuidApiIdentified;
use Lychen\UtilModel\Trait\CreatedAtTrait;
use Lychen\UtilModel\Trait\UpdatedAtTrait;

#[ORM\Entity(repositoryClass: LandRequestRepository::class)]
#[ORM\HasLifecycleCallbacks]
#[UniqueStatePerPerson(states: [LandRequestWorkflowPlace::DRAFT, LandRequestWorkflowPlace::PUBLISHED])]
class LandRequest extends AbstractIdOrmAndUuidApiIdentified implements StatePersonInterface
{
    use CreatedAtTrait;
    use UpdatedAtTrait;

    #[ORM\ManyToOne(inversedBy: 'landRequests')]
    #[ORM\JoinColumn(nullable: false)]
    private Person $person;

    #[ORM\Column(length: 255)]
    private string $state = LandRequestWorkflowPlace::DRAFT;

    /**
     * @var array|null Tiptap JSON Object
     *
     * @phpstan-var array<string, mixed>|null
     */
    #[ORM\Column(type: Types::JSON, nullable: true)]
    private ?array $message = null;

    #[ORM\Column(nullable: true)]
    private ?int $minimumSurfaceWanted = null;

    #[ORM\Column(length: 30)]
    private string $gardeningLevel = GardeningLevel::BEGINNER;

    #[ORM\Column]
    private bool $hasTools = false;

    #[ORM\Column(length: 255)]
    private string $title;

    #[ORM\Column(length: 30)]
    private string $preferredInteractionMode = LandInteractionMode::NO_PREFERENCE;

    #[ORM\Column]
    private bool $supportsLocalFoodSecurity = false;

    /**
     * @phpstan-var array<string>|null
     */
    #[ORM\Column(type: Types::JSON, nullable: true)]
    private ?array $sharingConditions = null;

    #[ORM\Column(type: Types::DATETIME_UTC_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $publishedAt = null;

    #[ORM\Column(type: Types::DATETIME_UTC_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $archivedAt = null;

    #[ORM\Column(type: Types::DATETIME_UTC_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $expirationDate = null;

    public function getPerson(): ?Person
    {
        return $this->person ?? null;
    }

    public function setPerson(?Person $person): static
    {
        // Null (from Person::removeLandRequest()) leaves it unset, as Doctrine does for a NOT NULL column.
        if (null === $person) {
            unset($this->person);
        } else {
            $this->person = $person;
        }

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

    /**
     * @phpstan-return array<string, mixed>|null
     */
    public function getMessage(): ?array
    {
        return $this->message;
    }

    /**
     * @phpstan-param array<string, mixed>|null $message
     */
    public function setMessage(?array $message): static
    {
        $this->message = $message;

        return $this;
    }

    public function getMinimumSurfaceWanted(): ?int
    {
        return $this->minimumSurfaceWanted;
    }

    public function setMinimumSurfaceWanted(?int $minimumSurfaceWanted): static
    {
        $this->minimumSurfaceWanted = $minimumSurfaceWanted;

        return $this;
    }

    public function getGardeningLevel(): ?string
    {
        return $this->gardeningLevel;
    }

    public function setGardeningLevel(string $gardeningLevel): static
    {
        $this->gardeningLevel = $gardeningLevel;

        return $this;
    }

    public function getHasTools(): ?bool
    {
        return $this->hasTools;
    }

    public function setHasTools(bool $hasTools): static
    {
        $this->hasTools = $hasTools;

        return $this;
    }

    public function getTitle(): ?string
    {
        return $this->title ?? null;
    }

    public function setTitle(string $title): static
    {
        $this->title = $title;

        return $this;
    }

    public function getPreferredInteractionMode(): ?string
    {
        return $this->preferredInteractionMode;
    }

    public function setPreferredInteractionMode(?string $preferredInteractionMode): static
    {
        $this->preferredInteractionMode = $preferredInteractionMode;

        return $this;
    }

    public function getSupportsLocalFoodSecurity(): ?bool
    {
        return $this->supportsLocalFoodSecurity;
    }

    public function setSupportsLocalFoodSecurity(bool $supportsLocalFoodSecurity): static
    {
        $this->supportsLocalFoodSecurity = $supportsLocalFoodSecurity;

        return $this;
    }

    /**
     * @phpstan-return array<string>|null
     */
    public function getSharingConditions(): ?array
    {
        return $this->sharingConditions;
    }

    /**
     * @phpstan-param array<string>|null $sharingConditions
     */
    public function setSharingConditions(?array $sharingConditions): static
    {
        $this->sharingConditions = $sharingConditions;

        return $this;
    }

    public function getPublishedAt(): ?\DateTimeImmutable
    {
        return $this->publishedAt;
    }

    public function setPublishedAt(?\DateTimeImmutable $publishedAt): static
    {
        $this->publishedAt = $publishedAt;

        return $this;
    }

    public function getArchivedAt(): ?\DateTimeImmutable
    {
        return $this->archivedAt;
    }

    public function setArchivedAt(?\DateTimeImmutable $archivedAt): static
    {
        $this->archivedAt = $archivedAt;

        return $this;
    }

    public function getExpirationDate(): ?\DateTimeImmutable
    {
        return $this->expirationDate;
    }

    public function setExpirationDate(?\DateTimeImmutable $expirationDate): static
    {
        $this->expirationDate = $expirationDate;

        return $this;
    }
}
