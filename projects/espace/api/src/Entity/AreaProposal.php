<?php

namespace App\Entity;

use App\Entity\Enum\AreaType;
use App\Entity\Enum\Compensation;
use App\Entity\Enum\SoilType;
use App\Entity\Enum\SunExposure;
use App\Repository\AreaProposalRepository;
use App\Workflow\AreaProposal\AreaProposalWorkflow;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Lychen\UtilModel\Abstract\AbstractIdOrmAndUuidApiIdentified;
use Lychen\UtilModel\Trait\CreatedAtTrait;
use Symfony\Component\Validator\Constraints\Choice;
use Symfony\Component\Validator\Constraints\Positive;

#[ORM\Entity(repositoryClass: AreaProposalRepository::class)]
class AreaProposal extends AbstractIdOrmAndUuidApiIdentified implements AreaListingInterface, GeolocatedInterface
{
    use AvailabilityTrait;
    use CreatedAtTrait;
    use GeolocatedTrait;

    #[ORM\Column(length: 255)]
    private string $title;

    #[ORM\Column(type: Types::TEXT)]
    private string $description;

    #[ORM\Column(length: 255)]
    #[Choice(choices: AreaProposalWorkflow::PLACES)]
    private string $place = AreaProposalWorkflow::PLACE_DRAFT;

    #[ORM\ManyToOne(inversedBy: 'areaProposals')]
    #[ORM\JoinColumn(nullable: false)]
    private Person $proposer;

    #[ORM\Column(type: Types::DATETIME_UTC_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $archivedAt = null;

    /**
     * Why moderation sent the listing back to its owner; cleared when it is submitted again.
     */
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $rejectionReason = null;

    #[ORM\Column(nullable: true)]
    #[Positive]
    private ?int $surfaceTotal = null;

    #[ORM\Column(nullable: true)]
    #[Positive]
    private ?int $surfaceToShare = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $city = null;

    #[ORM\Column(nullable: true)]
    private ?int $altitude = 0;

    #[ORM\Column(length: 32, nullable: true, enumType: AreaType::class)]
    private ?AreaType $areaType = null;

    // What the space offers: null when the owner did not say.
    #[ORM\Column(nullable: true)]
    private ?bool $waterAccess = null;

    #[ORM\Column(nullable: true)]
    private ?bool $toolsAvailable = null;

    #[ORM\Column(nullable: true)]
    private ?bool $storageAvailable = null;

    #[ORM\Column(nullable: true)]
    private ?bool $accessibleForReducedMobility = null;

    #[ORM\Column(length: 32, nullable: true, enumType: SunExposure::class)]
    private ?SunExposure $sunExposure = null;

    #[ORM\Column(length: 32, nullable: true, enumType: SoilType::class)]
    private ?SoilType $soilType = null;

    /**
     * The owner's rules, one sentence each, in their order.
     *
     * @var list<string>
     */
    #[ORM\Column(type: Types::JSON)]
    private array $rules = [];

    #[ORM\Column(length: 32, nullable: true, enumType: Compensation::class)]
    private ?Compensation $compensation = null;

    /**
     * @var Collection<int, AreaActivity>
     */
    #[ORM\ManyToMany(targetEntity: AreaActivity::class)]
    private Collection $activities;

    /**
     * In their order. Removed with the proposal, objects included (AreaProposalPhotoStorageListener).
     *
     * @var Collection<int, AreaProposalPhoto>
     */
    #[ORM\OneToMany(targetEntity: AreaProposalPhoto::class, mappedBy: 'proposal', cascade: ['remove'], orphanRemoval: true)]
    #[ORM\OrderBy(['position' => 'ASC', 'id' => 'ASC'])]
    private Collection $photos;

    public function __construct()
    {
        parent::__construct();
        $this->activities = new ArrayCollection();
        $this->photos = new ArrayCollection();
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

    public function getDescription(): ?string
    {
        return $this->description ?? null;
    }

    public function setDescription(string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getPlace(): ?string
    {
        return $this->place;
    }

    public function setPlace(string $place): static
    {
        $this->place = $place;

        return $this;
    }

    public function getProposer(): ?Person
    {
        return $this->proposer ?? null;
    }

    public function setProposer(Person $proposer): static
    {
        $this->proposer = $proposer;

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

    public function getRejectionReason(): ?string
    {
        return $this->rejectionReason;
    }

    public function setRejectionReason(?string $rejectionReason): static
    {
        $this->rejectionReason = $rejectionReason;

        return $this;
    }

    public function getSurfaceTotal(): ?int
    {
        return $this->surfaceTotal;
    }

    public function setSurfaceTotal(?int $surfaceTotal): static
    {
        $this->surfaceTotal = $surfaceTotal;

        return $this;
    }

    public function getSurfaceToShare(): ?int
    {
        return $this->surfaceToShare;
    }

    public function setSurfaceToShare(?int $surfaceToShare): static
    {
        $this->surfaceToShare = $surfaceToShare;

        return $this;
    }

    public function getCity(): ?string
    {
        return $this->city;
    }

    public function setCity(?string $city): static
    {
        $this->city = $city;

        return $this;
    }

    public function getAltitude(): ?int
    {
        return $this->altitude;
    }

    public function setAltitude(?int $altitude): static
    {
        $this->altitude = $altitude;

        return $this;
    }

    public function getAreaType(): ?AreaType
    {
        return $this->areaType;
    }

    public function setAreaType(?AreaType $areaType): static
    {
        $this->areaType = $areaType;

        return $this;
    }

    public function isWaterAccess(): ?bool
    {
        return $this->waterAccess;
    }

    public function setWaterAccess(?bool $waterAccess): static
    {
        $this->waterAccess = $waterAccess;

        return $this;
    }

    public function isToolsAvailable(): ?bool
    {
        return $this->toolsAvailable;
    }

    public function setToolsAvailable(?bool $toolsAvailable): static
    {
        $this->toolsAvailable = $toolsAvailable;

        return $this;
    }

    public function isStorageAvailable(): ?bool
    {
        return $this->storageAvailable;
    }

    public function setStorageAvailable(?bool $storageAvailable): static
    {
        $this->storageAvailable = $storageAvailable;

        return $this;
    }

    public function isAccessibleForReducedMobility(): ?bool
    {
        return $this->accessibleForReducedMobility;
    }

    public function setAccessibleForReducedMobility(?bool $accessibleForReducedMobility): static
    {
        $this->accessibleForReducedMobility = $accessibleForReducedMobility;

        return $this;
    }

    public function getSunExposure(): ?SunExposure
    {
        return $this->sunExposure;
    }

    public function setSunExposure(?SunExposure $sunExposure): static
    {
        $this->sunExposure = $sunExposure;

        return $this;
    }

    public function getSoilType(): ?SoilType
    {
        return $this->soilType;
    }

    public function setSoilType(?SoilType $soilType): static
    {
        $this->soilType = $soilType;

        return $this;
    }

    public function getCompensation(): ?Compensation
    {
        return $this->compensation;
    }

    public function setCompensation(?Compensation $compensation): static
    {
        $this->compensation = $compensation;

        return $this;
    }

    /**
     * @return list<string>
     */
    public function getRules(): array
    {
        return $this->rules;
    }

    /**
     * @param array<string> $rules
     */
    public function setRules(array $rules): static
    {
        $this->rules = array_values($rules);

        return $this;
    }

    /**
     * @return Collection<int, AreaProposalPhoto>
     */
    public function getPhotos(): Collection
    {
        return $this->photos;
    }

    /**
     * Its ready photos, in their order: what the API shows.
     *
     * @return list<AreaProposalPhoto>
     */
    public function getReadyPhotos(): array
    {
        $ready = array_values($this->photos->filter(static fn (AreaProposalPhoto $photo): bool => $photo->isReady())->toArray());
        usort($ready, static fn (AreaProposalPhoto $a, AreaProposalPhoto $b): int => $a->getPosition() <=> $b->getPosition());

        return $ready;
    }

    public function addPhoto(AreaProposalPhoto $photo): static
    {
        if (!$this->photos->contains($photo)) {
            $this->photos->add($photo);
            $photo->setProposal($this);
        }

        return $this;
    }

    public function removePhoto(AreaProposalPhoto $photo): static
    {
        $this->photos->removeElement($photo);

        return $this;
    }

    /**
     * @return Collection<int, AreaActivity>
     */
    public function getActivities(): Collection
    {
        return $this->activities;
    }

    public function addActivity(AreaActivity $activity): static
    {
        if (!$this->activities->contains($activity)) {
            $this->activities->add($activity);
        }

        return $this;
    }

    public function removeActivity(AreaActivity $activity): static
    {
        $this->activities->removeElement($activity);

        return $this;
    }
}
