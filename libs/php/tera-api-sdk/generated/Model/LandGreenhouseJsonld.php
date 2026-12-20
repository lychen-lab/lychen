<?php

namespace Lychen\TeraApiSdk\Generated\Model;

use Lychen\TeraApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\TeraApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class LandGreenhouseJsonld implements AdditionalPropertiesInterface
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
     * @var string|null
     */
    public ?string $name;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $constructionDate;
    /**
     * @var string|null
     */
    public ?string $land;
    /**
     * @var string|null
     */
    public ?string $landGreenhouseParameter;
    /**
     * @var string|null
     */
    public ?string $landGreenhouseSetting;
    /**
     * @var list<string>
     */
    public array $landAreas;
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
        return ['context' => '@context', 'id' => '@id', 'type' => '@type', 'name' => 'name', 'constructionDate' => 'constructionDate', 'land' => 'land', 'landGreenhouseParameter' => 'landGreenhouseParameter', 'landGreenhouseSetting' => 'landGreenhouseSetting', 'landAreas' => 'landAreas', 'uuid' => 'uuid', 'createdAt' => 'createdAt', 'updatedAt' => 'updatedAt'];
    }
}