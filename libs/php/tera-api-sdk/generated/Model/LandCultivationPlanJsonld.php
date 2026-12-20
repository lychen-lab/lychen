<?php

namespace Lychen\TeraApiSdk\Generated\Model;

use Lychen\TeraApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\TeraApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class LandCultivationPlanJsonld implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string|HydraItemBaseSchemaContextOneOf1
     */
    public $context;
    /**
     * @var string
     */
    public string $id;
    /**
     * @var string
     */
    public string $type;
    /**
     * @var string
     */
    public string $state;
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
    /**
     * @var string|null
     */
    public ?string $land;
    /**
     * @var string|null
     */
    public ?string $landArea;
    /**
     * @var string|null
     */
    public ?string $uuid;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $createdAt;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $updatedAt;
    public function definedProperties(): array
    {
        return ['context' => '@context', 'id' => '@id', 'type' => '@type', 'state' => 'state', 'startDate' => 'startDate', 'endDate' => 'endDate', 'expectedSowingDate' => 'expectedSowingDate', 'sowingDate' => 'sowingDate', 'expectedPlantingDate' => 'expectedPlantingDate', 'plantingDate' => 'plantingDate', 'expectedHarvestingDate' => 'expectedHarvestingDate', 'harvestingDate' => 'harvestingDate', 'forecastedEndDate' => 'forecastedEndDate', 'land' => 'land', 'landArea' => 'landArea', 'uuid' => 'uuid', 'createdAt' => 'createdAt', 'updatedAt' => 'updatedAt'];
    }
}