<?php

namespace Lychen\FloraApiSdk\Generated\Model;

use Lychen\FloraApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\FloraApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class CultivationJsonld implements AdditionalPropertiesInterface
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
     * An integer indicating the minimal temperature for the sowing in degrees Celsius
     *
     * @var int|null
     */
    public ?int $sowingMinimalTemperature;
    /**
     * An integer indicating the optimal temperature for the sowing in degrees Celsius
     *
     * @var int|null
     */
    public ?int $sowingMaximalTemperature;
    /**
     * An integer indicating the spacing between two plants in millimeters
     *
     * @var int|null
     */
    public ?int $plantingSpacing;
    /**
     * An integer indicating the minimal number of days to harvest
     *
     * @var int|null
     */
    public ?int $minimalDaysToHarvest;
    /**
     * An integer indicating the maximal number of days to harvest
     *
     * @var int|null
     */
    public ?int $maximalDaysToHarvest;
    /**
     * An integer indicating the temperature where the plant stop growing in degrees Celsius
     *
     * @var int|null
     */
    public ?int $vegetationTemperatureThreshold;
    /**
     * An array of integer indicating the recommended sowing months
     *
     * @var mixed
     */
    public $sowingMonths;
    /**
     * An array of integer indicating the expected harvesting months
     *
     * @var mixed
     */
    public $harvestingMonths;
    /**
     * @var string|null
     */
    public ?string $plant;
    /**
     * @var string
     */
    public string $maturity;
    /**
     * @var string
     */
    public string $exposure;
    /**
     * An integer indicating the minimal number of days to germination
     *
     * @var int|null
     */
    public ?int $minimalDaysToGermination;
    /**
     * An integer indicating the maximal number of days to germination
     *
     * @var int|null
     */
    public ?int $maximalDaysToGermination;
    /**
     * @var \DateTime
     */
    public \DateTime $createdAt;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $updatedAt;
    /**
     * @var int
     */
    public int $id2;
    /**
     * @var string|null
     */
    public ?string $ulid;
    public function definedProperties(): array
    {
        return ['context' => '@context', 'id' => '@id', 'type' => '@type', 'sowingMinimalTemperature' => 'sowingMinimalTemperature', 'sowingMaximalTemperature' => 'sowingMaximalTemperature', 'plantingSpacing' => 'plantingSpacing', 'minimalDaysToHarvest' => 'minimalDaysToHarvest', 'maximalDaysToHarvest' => 'maximalDaysToHarvest', 'vegetationTemperatureThreshold' => 'vegetationTemperatureThreshold', 'sowingMonths' => 'sowingMonths', 'harvestingMonths' => 'harvestingMonths', 'plant' => 'plant', 'maturity' => 'maturity', 'exposure' => 'exposure', 'minimalDaysToGermination' => 'minimalDaysToGermination', 'maximalDaysToGermination' => 'maximalDaysToGermination', 'createdAt' => 'createdAt', 'updatedAt' => 'updatedAt', 'id2' => 'id', 'ulid' => 'ulid'];
    }
}