<?php

namespace Lychen\EspaceApiSdk\Generated\Model;

use Lychen\EspaceApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\EspaceApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class HydraCollectionBaseSchemaView implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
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
    public ?string $first;
    /**
     * @var string|null
     */
    public ?string $last;
    /**
     * @var string|null
     */
    public ?string $previous;
    /**
     * @var string|null
     */
    public ?string $next;
    public function definedProperties(): array
    {
        return ['id' => '@id', 'type' => '@type', 'first' => 'first', 'last' => 'last', 'previous' => 'previous', 'next' => 'next'];
    }
}