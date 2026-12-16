<?php

namespace Lychen\FungaApiSdk\Generated\Model;

use Lychen\FungaApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\FungaApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class HydraCollectionBaseSchema implements AdditionalPropertiesInterface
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
    public function definedProperties(): array
    {
        return ['totalItems' => 'totalItems', 'search' => 'search', 'view' => 'view'];
    }
}