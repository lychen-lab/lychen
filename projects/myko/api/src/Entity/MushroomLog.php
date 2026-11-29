<?php

namespace App\Entity;

use App\Repository\MushroomLogRepository;
use App\Workflow\MushroomLog\MushroomLogWorkflow;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Lychen\UtilModel\Abstract\AbstractIdOrmAndUuidApiIdentified;
use Lychen\UtilModel\Trait\CreatedAtTrait;
use Lychen\UtilModel\Trait\UpdatedAtTrait;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;

/**
 * A mushroom log (bûche), always in a zone. It has no owner of its own: it belongs to the owner
 * of its zone, so every query reaches it through the zone. Its label is unique per owner, not per
 * zone (UniqueEntity, checked once the input DTO is mapped onto the entity). The workflow moves
 * its state: a log starts prepared.
 */
#[ORM\Entity(repositoryClass: MushroomLogRepository::class)]
#[ORM\HasLifecycleCallbacks]
#[UniqueEntity(
    fields: ['label', 'zone'],
    message: 'You already have a mushroom log with this label.',
    errorPath: 'label',
    repositoryMethod: 'findByLabelOfZoneOwner',
)]
class MushroomLog extends AbstractIdOrmAndUuidApiIdentified
{
    use CreatedAtTrait;
    use UpdatedAtTrait;

    #[ORM\Column(length: 255)]
    private string $label;

    #[ORM\Column(type: Types::DATE_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $cutAt = null;

    #[ORM\Column(nullable: true)]
    private ?int $diameterCm = null;

    #[ORM\Column(nullable: true)]
    private ?int $lengthCm = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $notes = null;

    #[ORM\Column(length: 20)]
    private string $state = MushroomLogWorkflow::PLACE_PREPARED;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private Zone $zone;

    #[ORM\ManyToOne]
    private ?WoodSpecies $woodSpecies = null;

    // Read-only: the owning side is Inoculation::$mushroomLog.
    #[ORM\OneToOne(mappedBy: 'mushroomLog')]
    private ?Inoculation $inoculation = null;

    // Not columns: 0 unless MushroomLogProvider filled them, which it does on each read of the API.
    private int $totalHarvestedGrams = 0;

    private int $harvestCount = 0;

    public function getLabel(): string
    {
        return $this->label;
    }

    public function setLabel(string $label): static
    {
        $this->label = $label;

        return $this;
    }

    public function getCutAt(): ?\DateTimeImmutable
    {
        return $this->cutAt;
    }

    public function setCutAt(?\DateTimeImmutable $cutAt): static
    {
        $this->cutAt = $cutAt;

        return $this;
    }

    public function getDiameterCm(): ?int
    {
        return $this->diameterCm;
    }

    public function setDiameterCm(?int $diameterCm): static
    {
        $this->diameterCm = $diameterCm;

        return $this;
    }

    public function getLengthCm(): ?int
    {
        return $this->lengthCm;
    }

    public function setLengthCm(?int $lengthCm): static
    {
        $this->lengthCm = $lengthCm;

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

    public function getState(): string
    {
        return $this->state;
    }

    // The workflow's marking store: change the state by applying a transition, never directly.
    public function setState(string $state): static
    {
        $this->state = $state;

        return $this;
    }

    public function getZone(): Zone
    {
        return $this->zone;
    }

    public function setZone(Zone $zone): static
    {
        $this->zone = $zone;

        return $this;
    }

    public function getWoodSpecies(): ?WoodSpecies
    {
        return $this->woodSpecies;
    }

    public function setWoodSpecies(?WoodSpecies $woodSpecies): static
    {
        $this->woodSpecies = $woodSpecies;

        return $this;
    }

    public function getInoculation(): ?Inoculation
    {
        return $this->inoculation;
    }

    public function getTotalHarvestedGrams(): int
    {
        return $this->totalHarvestedGrams;
    }

    public function getHarvestCount(): int
    {
        return $this->harvestCount;
    }

    public function setHarvestTotals(int $totalHarvestedGrams, int $harvestCount): static
    {
        $this->totalHarvestedGrams = $totalHarvestedGrams;
        $this->harvestCount = $harvestCount;

        return $this;
    }
}
