<?php

namespace Lychen\Api\Trait;

/**
 * The code of an API resource class holding reference data (exposure, maturity,
 * characteristic...), mapped from its entity's.
 */
trait CodeProperty
{
    public ?string $code = null;
}
