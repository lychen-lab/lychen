<?php

namespace Lychen\FloraApiSdk\Generated\Model;

use Lychen\FloraApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\FloraApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class SpeciesJsonld implements AdditionalPropertiesInterface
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
    public string $code;
    /**
     * @var string
     */
    public string $family;
    /**
     * @var list<string>
     */
    public array $plants;
    /**
     * @var \DateTime
     */
    public \DateTime $createdAt;
    /**
     * @var \DateTime
     */
    public \DateTime $updatedAt;
    /**
     * @var string
     */
    public string $uuid;
    public function definedProperties(): array
    {
        return ['context' => '@context', 'id' => '@id', 'type' => '@type', 'code' => 'code', 'family' => 'family', 'plants' => 'plants', 'createdAt' => 'createdAt', 'updatedAt' => 'updatedAt', 'uuid' => 'uuid'];
    }
}