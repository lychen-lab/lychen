<?php

namespace Lychen\TeraApiSdk\Generated\Model;

use Lychen\TeraApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\TeraApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class LandCultivationPlanLandCultivationPlanPost implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string
     */
    public string $land;
    /**
     * @var string|null
     */
    public ?string $landArea;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $startDate;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $endDate;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $expectedSowingDate;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $sowingDate;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $expectedPlantingDate;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $plantingDate;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $expectedHarvestingDate;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $harvestingDate;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $forecastedEndDate;
    public function definedProperties(): array
    {
        return ['land' => 'land', 'landArea' => 'landArea', 'startDate' => 'startDate', 'endDate' => 'endDate', 'expectedSowingDate' => 'expectedSowingDate', 'sowingDate' => 'sowingDate', 'expectedPlantingDate' => 'expectedPlantingDate', 'plantingDate' => 'plantingDate', 'expectedHarvestingDate' => 'expectedHarvestingDate', 'harvestingDate' => 'harvestingDate', 'forecastedEndDate' => 'forecastedEndDate'];
    }
}