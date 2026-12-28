<?php

namespace App\Entity;

use App\Entity\Enum\AreaType;
use App\Repository\AreaRequestRepository;
use App\Workflow\AreaRequest\AreaRequestWorkflow;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Lychen\UtilModel\Abstract\AbstractIdOrmAndUuidApiIdentified;
use Lychen\UtilModel\Trait\CreatedAtTrait;
use Symfony\Component\Validator\Constraints\Choice;
use Symfony\Component\Validator\Constraints\Positive;

#[ORM\Entity(repositoryClass: AreaRequestRepository::class)]
class AreaRequest extends AbstractIdOrmAndUuidApiIdentified implements AreaListingInterface, GeolocatedInterface
{
    use AvailabilityTrait;
    use CreatedAtTrait;
    use GeolocatedTrait;

    #[ORM\Column(length: 255)]
    private string $title;

    #[ORM\Column(type: Types::TEXT)]
    private string $description;

    #[ORM\Column(length: 255)]
    #[Choice(choices: AreaRequestWorkflow::PLACES)]
    private string $place = AreaRequestWorkflow::PLACE_DRAFT;

    #[ORM\ManyToOne(inversedBy: 'areaRequests')]
    #[ORM\JoinColumn(nullable: false)]
    private Person $requester;

    #[ORM\Column(nullable: true)]
    #[Positive]
    private ?int $minimalSurfaceRequested = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $city = null;

    #[ORM\Column(type: Types::DATETIME_UTC_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $archivedAt = null;

    /**
     * Why moderation sent the listing back to its owner; cleared when it is submitted again.
     */
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $rejectionReason = null;

    /**
     * The kinds of space the requester would take, any of them: none said, any kind.
     *
     * @var list<value-of<AreaType>>
     */
    #[ORM\Column(type: Types::JSON, options: ['jsonb' => true])]
    private array $areaTypes = [];

    /**
     * How far from its postal code the requester would go, in km.
     */
    #[ORM\Column(nullable: true)]
    private ?int $searchRadius = null;

    /**
     * @var Collection<int, AreaActivity>
     */
    #[ORM\ManyToMany(targetEntity: AreaActivity::class)]
    private Collection $activities;

    public function __construct()
    {
        parent::__construct();
        $this->activities = new ArrayCollection();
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

    public function getRequester(): ?Person
    {
        return $this->requester ?? null;
    }

    public function setRequester(Person $requester): static
    {
        $this->requester = $requester;

        return $this;
    }

    public function getMinimalSurfaceRequested(): ?int
    {
        return $this->minimalSurfaceRequested;
    }

    public function setMinimalSurfaceRequested(?int $minimalSurfaceRequested): static
    {
        $this->minimalSurfaceRequested = $minimalSurfaceRequested;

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

    /**
     * @return list<value-of<AreaType>>
     */
    public function getAreaTypes(): array
    {
        return $this->areaTypes;
    }

    /**
     * @param list<value-of<AreaType>> $areaTypes
     */
    public function setAreaTypes(array $areaTypes): static
    {
        $this->areaTypes = array_values(array_unique($areaTypes));

        return $this;
    }

    public function getSearchRadius(): ?int
    {
        return $this->searchRadius;
    }

    public function setSearchRadius(?int $searchRadius): static
    {
        $this->searchRadius = $searchRadius;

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
