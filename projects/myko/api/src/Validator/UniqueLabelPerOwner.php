<?php

namespace App\Validator;

use Symfony\Component\Validator\Constraint;

/**
 * A mushroom log's label is unique among the logs of its owner, the owner of its zone. Put it on
 * the entity: API Platform validates it once the input DTO is mapped onto it.
 */
#[\Attribute(\Attribute::TARGET_CLASS)]
final class UniqueLabelPerOwner extends Constraint
{
    public string $message = 'You already have a mushroom log with this label.';

    public function getTargets(): string
    {
        return self::CLASS_CONSTRAINT;
    }
}
