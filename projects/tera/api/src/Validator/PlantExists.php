<?php

namespace App\Validator;

use Symfony\Component\Validator\Constraint;

#[\Attribute(\Attribute::TARGET_PROPERTY)]
class PlantExists extends Constraint
{
    /*
     * The plant must exist in Flora's catalogue (PlantVerifier asks Flora).
     */
    public string $message = 'The plant "{{ value }}" is not valid.';
}
