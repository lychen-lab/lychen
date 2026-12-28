<?php

namespace App\Validator;

use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Constraints\Compound;

/**
 * The operators of a ComparisonFilter on a surface (`surfaceToShare[gte]=100`), which checks no
 * value itself: each takes a whole number of m² that PostgreSQL's INT holds, `between` two of
 * them. An empty value is no filter, as ComparisonFilter has it.
 */
#[\Attribute(\Attribute::TARGET_PROPERTY)]
final class SurfaceComparison extends Compound
{
    /**
     * @param array<string, mixed> $options
     */
    protected function getConstraints(array $options): array
    {
        $surface = new Assert\Regex('/^\d{1,9}$/D', message: 'Write a whole number of m².');

        return [
            new Assert\Collection(
                fields: [
                    'gt' => $surface,
                    'gte' => $surface,
                    'lt' => $surface,
                    'lte' => $surface,
                    'ne' => $surface,
                    'between' => new Assert\Regex('/^\d{1,9}\.\.\d{1,9}$/D', message: 'Write two whole numbers of m²: 50..200.'),
                ],
                allowExtraFields: true,
                allowMissingFields: true,
            ),
        ];
    }
}
