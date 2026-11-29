<?php

namespace App\Validator;

use Symfony\Component\Validator\Constraint;

/**
 * The uuid must identify a zone of the current person. A zone that does not exist and the zone
 * of someone else give the same violation, so that the latter's existence does not leak.
 */
#[\Attribute(\Attribute::TARGET_PROPERTY)]
final class ZoneOfCurrentPerson extends Constraint
{
    public string $message = 'The UUID "{{ uuid }}" does not match any of your zones.';
}
