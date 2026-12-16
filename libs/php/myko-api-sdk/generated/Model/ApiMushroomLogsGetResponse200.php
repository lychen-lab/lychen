<?php

namespace Lychen\MykoApiSdk\Generated\Model;

use Lychen\MykoApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\MykoApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class ApiMushroomLogsGetResponse200 implements AdditionalPropertiesInterface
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
     * @var HydraCollectionBaseSchemaView
     */
    public HydraCollectionBaseSchemaView $view;
    /**
     * @var list<MushroomLogJsonld>
     */
    public array $member;
    public function definedProperties(): array
    {
        return ['totalItems' => 'totalItems', 'search' => 'search', 'view' => 'view', 'member' => 'member'];
    }
}