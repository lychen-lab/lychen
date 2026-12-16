<?php

namespace Lychen\MykoApiSdk\Generated\Model;

use Lychen\MykoApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\MykoApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class InoculationJsonld implements AdditionalPropertiesInterface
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
     * OneToOne: the uuid of the inoculated mushroom log.
     *
     * @var string|null
     */
    public ?string $mushroomLog;
    /**
     * ManyToOne: the uuid of the strain.
     *
     * @var string|null
     */
    public ?string $strain;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $inoculatedAt;
    /**
     * @var string|null
     */
    public ?string $method;
    /**
     * @var int|null
     */
    public ?int $quantity;
    /**
     * @var string|null
     */
    public ?string $notes;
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
        return ['context' => '@context', 'id' => '@id', 'type' => '@type', 'mushroomLog' => 'mushroomLog', 'strain' => 'strain', 'inoculatedAt' => 'inoculatedAt', 'method' => 'method', 'quantity' => 'quantity', 'notes' => 'notes', 'uuid' => 'uuid', 'createdAt' => 'createdAt', 'updatedAt' => 'updatedAt'];
    }
}