<?php

namespace App\Api\Resource\HarvestStat;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\QueryParameter;
use App\Api\State\HarvestStatProvider;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * The current person's harvests, totalled by one group (HarvestStatProvider): computed on each
 * request, never stored. `groupBy` is required; `from` and `to` are days (YYYY-MM-DD), both
 * inclusive, on the harvest day.
 *
 * `key` is the uuid of the log, strain, fungus species, wood species or zone, or the month
 * (YYYY-MM). `label` is what the app shows: the log's label, the strain's or the zone's name, the
 * species' code (the app translates it), or the month again. The harvests of a log without a strain
 * (not inoculated) or without a wood species add up in one group whose key and label are null.
 *
 * Sorted by totalGrams descending, by month ascending for `month`. Not paginated: there is one
 * group per log at most.
 */
#[ApiResource]
#[GetCollection(
    paginationEnabled: false,
    provider: HarvestStatProvider::class,
    parameters: [
        'groupBy' => new QueryParameter(
            schema: ['type' => 'string', 'enum' => HarvestStatProvider::GROUP_BY],
            required: true,
            description: 'What the harvests are totalled by',
        ),
        'from' => new QueryParameter(
            schema: ['type' => 'string', 'format' => 'date'],
            constraints: [new Assert\NotBlank(allowNull: true), new Assert\Date()],
            description: 'First harvest day, inclusive (YYYY-MM-DD)',
        ),
        'to' => new QueryParameter(
            schema: ['type' => 'string', 'format' => 'date'],
            constraints: [new Assert\NotBlank(allowNull: true), new Assert\Date()],
            description: 'Last harvest day, inclusive (YYYY-MM-DD)',
        ),
    ],
)]
final readonly class HarvestStat
{
    public function __construct(
        public ?string $key,
        public ?string $label,
        public int $totalGrams,
        public int $harvestCount,
    ) {
    }
}
