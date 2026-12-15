<?php

namespace App\Entity;

use App\Repository\LandCultivationPlanRepository;
use App\Security\Interface\LandAwareInterface;
use App\Workflow\LandCultivationPlan\LandCultivationPlanWorkflowPlace;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Lychen\UtilModel\Abstract\AbstractIdOrmAndUuidApiIdentified;
use Lychen\UtilModel\Trait\CreatedAtTrait;
use Lychen\UtilModel\Trait\UpdatedAtTrait;

#[ORM\Entity(repositoryClass: LandCultivationPlanRepository::class)]
#[ORM\HasLifecycleCallbacks]
class LandCultivationPlan extends AbstractIdOrmAndUuidApiIdentified implements LandAwareInterface
{
    use CreatedAtTrait;
    use UpdatedAtTrait;

    #[ORM\Column(type: Types::DATETIME_UTC_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $startDate = null;

    #[ORM\Column(type: Types::DATETIME_UTC_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $endDate = null;

    #[ORM\Column(type: Types::DATETIME_UTC_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $expectedSowingDate = null;

    #[ORM\Column(type: Types::DATETIME_UTC_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $sowingDate = null;

    #[ORM\Column(type: Types::DATETIME_UTC_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $expectedPlantingDate = null;

    #[ORM\Column(type: Types::DATETIME_UTC_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $plantingDate = null;

    #[ORM\Column(type: Types::DATETIME_UTC_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $expectedHarvestingDate = null;

    #[ORM\Column(type: Types::DATETIME_UTC_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $harvestingDate = null;

    #[ORM\Column(type: Types::DATETIME_UTC_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $forecastedEndDate = null;

    #[ORM\Column(length: 255)]
    private string $state = LandCultivationPlanWorkflowPlace::DRAFT;

    #[ORM\ManyToOne(inversedBy: 'landCultivationPlans')]
    #[ORM\JoinColumn(nullable: false)]
    private Land $land;

    #[ORM\ManyToOne(inversedBy: 'landCultivationPlans')]
    private ?LandArea $landArea = null;

    public function getStartDate(): ?\DateTimeInterface
    {
        return $this->startDate;
    }

    public function setStartDate(?\DateTimeInterface $startDate): static
    {
        $this->startDate = $startDate;

        return $this;
    }

    public function getEndDate(): ?\DateTimeInterface
    {
        return $this->endDate;
    }

    public function setEndDate(?\DateTimeInterface $endDate): static
    {
        $this->endDate = $endDate;

        return $this;
    }

    public function getExpectedSowingDate(): ?\DateTimeInterface
    {
        return $this->expectedSowingDate;
    }

    public function setExpectedSowingDate(?\DateTimeInterface $expectedSowingDate): static
    {
        $this->expectedSowingDate = $expectedSowingDate;

        return $this;
    }

    public function getSowingDate(): ?\DateTimeInterface
    {
        return $this->sowingDate;
    }

    public function setSowingDate(?\DateTimeInterface $sowingDate): static
    {
        $this->sowingDate = $sowingDate;

        return $this;
    }

    public function getExpectedPlantingDate(): ?\DateTimeInterface
    {
        return $this->expectedPlantingDate;
    }

    public function setExpectedPlantingDate(?\DateTimeInterface $expectedPlantingDate): static
    {
        $this->expectedPlantingDate = $expectedPlantingDate;

        return $this;
    }

    public function getPlantingDate(): ?\DateTimeInterface
    {
        return $this->plantingDate;
    }

    public function setPlantingDate(?\DateTimeInterface $plantingDate): static
    {
        $this->plantingDate = $plantingDate;

        return $this;
    }

    public function getExpectedHarvestingDate(): ?\DateTimeInterface
    {
        return $this->expectedHarvestingDate;
    }

    public function setExpectedHarvestingDate(?\DateTimeInterface $expectedHarvestingDate): static
    {
        $this->expectedHarvestingDate = $expectedHarvestingDate;

        return $this;
    }

    public function getHarvestingDate(): ?\DateTimeInterface
    {
        return $this->harvestingDate;
    }

    public function setHarvestingDate(?\DateTimeInterface $harvestingDate): static
    {
        $this->harvestingDate = $harvestingDate;

        return $this;
    }

    public function getForecastedEndDate(): ?\DateTimeInterface
    {
        return $this->forecastedEndDate;
    }

    public function setForecastedEndDate(?\DateTimeInterface $forecastedEndDate): static
    {
        $this->forecastedEndDate = $forecastedEndDate;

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

    public function getLand(): ?Land
    {
        return $this->land ?? null;
    }

    public function setLand(?Land $land): static
    {
        // Null (from Land::removeLandCultivationPlan()) leaves it unset, as Doctrine does for a NOT NULL column.
        if (null === $land) {
            unset($this->land);
        } else {
            $this->land = $land;
        }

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
}
