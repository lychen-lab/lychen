<?php

namespace Lychen\MykoApiSdk\Generated\Model;

use Lychen\MykoApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\MykoApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class InoculationInoculationPost implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string
     */
    public string $mushroomLog;
    /**
     * @var string
     */
    public string $strain;
    /**
     * @var \DateTime
     */
    public \DateTime $inoculatedAt;
    /**
     * @var string
     */
    public string $method;
    /**
     * @var int|null
     */
    public ?int $quantity;
    /**
     * @var string|null
     */
    public ?string $notes;
    public function definedProperties(): array
    {
        return ['mushroomLog' => 'mushroomLog', 'strain' => 'strain', 'inoculatedAt' => 'inoculatedAt', 'method' => 'method', 'quantity' => 'quantity', 'notes' => 'notes'];
    }
}