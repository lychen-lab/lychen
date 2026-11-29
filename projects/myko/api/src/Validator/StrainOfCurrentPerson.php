<?php

namespace App\Validator;

use Symfony\Component\Validator\Constraint;

/**
 * The uuid must identify a strain of the current person. A strain that does not exist and the
 * strain of someone else give the same violation, so that the latter's existence does not leak.
 */
#[\Attribute(\Attribute::TARGET_PROPERTY)]
final class StrainOfCurrentPerson extends Constraint
{
    public string $message = 'The UUID "{{ uuid }}" does not match any of your strains.';
}
