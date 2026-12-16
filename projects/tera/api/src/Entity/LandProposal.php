<?php

namespace App\Entity;

use App\Constant\GardeningLevel;
use App\Constant\LandInteractionMode;
use App\Entity\Interface\StateLandInterface;
use App\Repository\LandProposalRepository;
use App\Security\Interface\LandAwareInterface;
use App\Validator\LandProposalOnlyOneStatePerLand;
use App\Workflow\LandProposal\LandProposalWorkflowPlace;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Lychen\UtilModel\Abstract\AbstractIdOrmAndUuidApiIdentified;
use Lychen\UtilModel\Trait\CreatedAtTrait;
use Lychen\UtilModel\Trait\UpdatedAtTrait;

#[ORM\Entity(repositoryClass: LandProposalRepository::class)]
#[ORM\HasLifecycleCallbacks]
#[LandProposalOnlyOneStatePerLand(states: [LandProposalWorkflowPlace::DRAFT, LandProposalWorkflowPlace::PUBLISHED])]
class LandProposal extends AbstractIdOrmAndUuidApiIdentified implements StateLandInterface, LandAwareInterface
{
    use CreatedAtTrait;
    use UpdatedAtTrait;

    #[ORM\Column(length: 255)]
    private string $title;

    /**
     * @var array|null Tiptap JSON Object
     *
     * @phpstan-var array<string, mixed>|null
     */
    #[ORM\Column(type: Types::JSON, nullable: true)]
    private ?array $description = null;

    #[ORM\Column(length: 20)]
    private string $soilType;

    #[ORM\Column(length: 20)]
    private string $orientation;

    #[ORM\Column]
    private bool $hasParking = false;

    #[ORM\Column]
    private bool $hasTools = false;

    #[ORM\Column]
    private bool $hasShed = false;

    #[ORM\Column]
    private bool $hasWaterPoint = false;

    #[ORM\Column]
    private bool $hasIndependentAccess = false;

    #[ORM\Column(length: 255)]
    private string $gardenState;

    #[ORM\Column(length: 30)]
    private string $preferredInteractionMode = LandInteractionMode::NO_PREFERENCE;

    #[ORM\Column(length: 30)]
    private string $gardeningLevel = GardeningLevel::BEGINNER;

    #[ORM\Column(length: 30)]
    private string $lookingForGardenerLevel;

    #[ORM\Column]
    private int $gardenTotalSurface;

    #[ORM\Column]
    private bool $foodSecurityParticipation = false;

    #[ORM\ManyToOne(inversedBy: 'landProposals')]
    #[ORM\JoinColumn(nullable: false)]
    private Land $land;

    #[ORM\Column(length: 255)]
    private string $state = LandProposalWorkflowPlace::DRAFT;

    /**
     * @phpstan-var array<string>|null
     */
    #[ORM\Column(type: Types::JSON, nullable: true, options: ['jsonb' => true])]
    private ?array $sharingConditions = null;

    #[ORM\Column(type: Types::DATETIME_UTC_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $publishedAt = null;

    #[ORM\Column(type: Types::DATETIME_UTC_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $archivedAt = null;

    #[ORM\Column(type: Types::DATETIME_UTC_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $expirationDate = null;

    public function getTitle(): ?string
    {
        return $this->title ?? null;
    }

    public function setTitle(string $title): static
    {
        $this->title = $title;

        return $this;
    }

    /**
     * @phpstan-return array<string, mixed>|null
     */
    public function getDescription(): ?array
    {
        return $this->description;
    }

    /**
     * @phpstan-param array<string, mixed>|null $description
     */
    public function setDescription(?array $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getSoilType(): ?string
    {
        return $this->soilType ?? null;
    }

    public function setSoilType(string $soilType): static
    {
        $this->soilType = $soilType;

        return $this;
    }

    public function getOrientation(): ?string
    {
        return $this->orientation ?? null;
    }

    public function setOrientation(string $orientation): static
    {
        $this->orientation = $orientation;

        return $this;
    }

    public function getHasParking(): ?bool
    {
        return $this->hasParking;
    }

    public function setHasParking(bool $hasParking): static
    {
        $this->hasParking = $hasParking;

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

    public function getHasShed(): ?bool
    {
        return $this->hasShed;
    }

    public function setHasShed(bool $hasShed): static
    {
        $this->hasShed = $hasShed;

        return $this;
    }

    public function getHasWaterPoint(): ?bool
    {
        return $this->hasWaterPoint;
    }

    public function setHasWaterPoint(bool $hasWaterPoint): static
    {
        $this->hasWaterPoint = $hasWaterPoint;

        return $this;
    }

    public function getHasIndependentAccess(): ?bool
    {
        return $this->hasIndependentAccess;
    }

    public function setHasIndependentAccess(bool $hasIndependentAccess): static
    {
        $this->hasIndependentAccess = $hasIndependentAccess;

        return $this;
    }

    public function getGardenState(): ?string
    {
        return $this->gardenState ?? null;
    }

    public function setGardenState(string $gardenState): static
    {
        $this->gardenState = $gardenState;

        return $this;
    }

    public function getPreferredInteractionMode(): ?string
    {
        return $this->preferredInteractionMode;
    }

    public function setPreferredInteractionMode(string $preferredInteractionMode): static
    {
        $this->preferredInteractionMode = $preferredInteractionMode;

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

    public function getLookingForGardenerLevel(): ?string
    {
        return $this->lookingForGardenerLevel ?? null;
    }

    public function setLookingForGardenerLevel(string $lookingForGardenerLevel): static
    {
        $this->lookingForGardenerLevel = $lookingForGardenerLevel;

        return $this;
    }

    public function getGardenTotalSurface(): ?int
    {
        return $this->gardenTotalSurface ?? null;
    }

    public function setGardenTotalSurface(int $gardenTotalSurface): static
    {
        $this->gardenTotalSurface = $gardenTotalSurface;

        return $this;
    }

    public function getFoodSecurityParticipation(): ?bool
    {
        return $this->foodSecurityParticipation;
    }

    public function setFoodSecurityParticipation(bool $foodSecurityParticipation): static
    {
        $this->foodSecurityParticipation = $foodSecurityParticipation;

        return $this;
    }

    public function getLand(): ?Land
    {
        return $this->land ?? null;
    }

    public function setLand(?Land $land): static
    {
        // Null (from Land::removeLandProposal()) leaves it unset, as Doctrine does for a NOT NULL column.
        if (null === $land) {
            unset($this->land);
        } else {
            $this->land = $land;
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
