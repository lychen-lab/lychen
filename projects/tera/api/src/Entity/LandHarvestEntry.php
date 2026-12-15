<?php

namespace App\Entity;

use App\Constant\HarvestQuality;
use App\Repository\LandHarvestEntryRepository;
use App\Security\Interface\LandAwareInterface;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Lychen\UtilModel\Abstract\AbstractIdOrmAndUuidApiIdentified;
use Lychen\UtilModel\Trait\CreatedAtTrait;
use Lychen\UtilModel\Trait\UpdatedAtTrait;
use Symfony\Bridge\Doctrine\Types\UuidType;
use Symfony\Component\Uid\Uuid;

#[ORM\Entity(repositoryClass: LandHarvestEntryRepository::class)]
#[ORM\HasLifecycleCallbacks]
class LandHarvestEntry extends AbstractIdOrmAndUuidApiIdentified implements LandAwareInterface
{
    use CreatedAtTrait;
    use UpdatedAtTrait;

    #[ORM\ManyToOne(inversedBy: 'landHarvestEntries')]
    #[ORM\JoinColumn(nullable: false)]
    private Land $land;

    #[ORM\Column]
    private int $weight;

    /**
     * @var array|null Tiptap JSON Object
     *
     * @phpstan-var array<string, mixed>|null
     */
    #[ORM\Column(type: Types::JSON, nullable: true)]
    private ?array $notes = null;

    #[ORM\Column(type: Types::DATETIME_UTC_IMMUTABLE)]
    private \DateTimeImmutable $harvestedAt;

    #[ORM\Column(length: 255)]
    private string $quality = HarvestQuality::STANDARD;

    #[ORM\Column(type: UuidType::NAME)]
    private ?Uuid $plantId = null;

    public function getLand(): ?Land
    {
        return $this->land ?? null;
    }

    public function setLand(?Land $land): static
    {
        // Null (from Land::removeLandHarvestEntry()) leaves it unset, as Doctrine does for a NOT NULL column.
        if (null === $land) {
            unset($this->land);
        } else {
            $this->land = $land;
        }

        return $this;
    }

    public function getWeight(): ?int
    {
        return $this->weight ?? null;
    }

    public function setWeight(int $weight): static
    {
        $this->weight = $weight;

        return $this;
    }

    /**
     * @phpstan-return array<string, mixed>|null
     */
    public function getNotes(): ?array
    {
        return $this->notes;
    }

    /**
     * @phpstan-param array<string, mixed>|null $notes
     */
    public function setNotes(?array $notes): static
    {
        $this->notes = $notes;

        return $this;
    }

    public function getHarvestedAt(): ?\DateTimeImmutable
    {
        return $this->harvestedAt ?? null;
    }

    public function setHarvestedAt(\DateTimeImmutable $harvestedAt): static
    {
        $this->harvestedAt = $harvestedAt;

        return $this;
    }

    #[ORM\PrePersist]
    public function setHarvestedAtValue(): void
    {
        if (!isset($this->harvestedAt)) {
            $this->harvestedAt = new \DateTimeImmutable();
        }
    }

    public function getQuality(): ?string
    {
        return $this->quality;
    }

    public function setQuality(string $quality): static
    {
        $this->quality = $quality;

        return $this;
    }

    public function getPlantId(): ?Uuid
    {
        return $this->plantId;
    }

    public function setPlantId(Uuid $plantId): static
    {
        $this->plantId = $plantId;

        return $this;
    }
}
