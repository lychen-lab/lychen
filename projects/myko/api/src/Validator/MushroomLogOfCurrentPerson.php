<?php

namespace App\Validator;

use Symfony\Component\Validator\Constraint;

/**
 * The uuid must identify a mushroom log in a zone of the current person. A log that does not
 * exist and the log of someone else give the same violation, so that the latter's existence
 * does not leak.
 */
#[\Attribute(\Attribute::TARGET_PROPERTY)]
final class MushroomLogOfCurrentPerson extends Constraint
{
    public string $message = 'The UUID "{{ uuid }}" does not match any of your mushroom logs.';
}
