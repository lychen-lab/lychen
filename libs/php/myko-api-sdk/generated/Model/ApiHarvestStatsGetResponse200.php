<?php

namespace Lychen\MykoApiSdk\Generated\Model;

use Lychen\MykoApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\MykoApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class ApiHarvestStatsGetResponse200 implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var int
     */
    public int $totalItems;
    /**
     * @var HydraCollectionBaseSchemaNoPaginationSearch
     */
    public HydraCollectionBaseSchemaNoPaginationSearch $search;
    /**
     * @var list<HarvestStatJsonld>
     */
    public array $member;
    public function definedProperties(): array
    {
        return ['totalItems' => 'totalItems', 'search' => 'search', 'member' => 'member'];
    }
}