<?php

namespace Lychen\TeraApiSdk\Generated\Model;

use Lychen\TeraApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\TeraApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class ApiAddressesGetResponse200 implements AdditionalPropertiesInterface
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
     * @var list<AddressJsonld>
     */
    public array $member;
    public function definedProperties(): array
    {
        return ['totalItems' => 'totalItems', 'search' => 'search', 'view' => 'view', 'member' => 'member'];
    }
}