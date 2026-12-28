<?php

namespace Lychen\EspaceApiSdk\Generated\Model;

use Lychen\EspaceApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\EspaceApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class AreaMatchAreaMatchPost implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string|null
     */
    public ?string $proposal;
    /**
     * One of the requester's own requests, still open.
     *
     * @var string|null
     */
    public ?string $request;
    /**
     * @var string
     */
    public string $introduction = '';
    public function definedProperties(): array
    {
        return ['proposal' => 'proposal', 'request' => 'request', 'introduction' => 'introduction'];
    }
}