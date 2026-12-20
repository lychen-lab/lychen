<?php

namespace Lychen\EspaceApiSdk\Generated\Model;

use Lychen\EspaceApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\EspaceApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class AreaProposalCountsJsonld implements AdditionalPropertiesInterface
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
     * The number of items per value of the field. A value no item holds is absent.
     *
     * @var iterable<string, int>
     */
    public iterable $counts;
    /**
     * The number of items, whatever their value: the sum of the counts.
     *
     * @var int
     */
    public int $total;
    public function definedProperties(): array
    {
        return ['context' => '@context', 'id' => '@id', 'type' => '@type', 'counts' => 'counts', 'total' => 'total'];
    }
}