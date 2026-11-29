<?php

namespace App\Api\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Api\Resource\HarvestStat\HarvestStat;
use App\Entity\Person;
use Doctrine\DBAL\Connection;
use Symfony\Bundle\SecurityBundle\Security;

/**
 * Totals the current person's harvests by one group, in one SQL query: the harvests of the logs
 * in their zones only, so another person's never count. HarvestStat validates the query
 * parameters before this provider runs.
 *
 * @implements ProviderInterface<HarvestStat>
 */
final readonly class HarvestStatProvider implements ProviderInterface
{
    public const GROUP_BY = ['mushroomLog', 'strain', 'fungusSpecies', 'woodSpecies', 'zone', 'month'];

    // Each group's key and label, as SQL expressions on the joins of provide().
    private const KEY_AND_LABEL = [
        'mushroomLog' => ['l.uuid', 'l.label'],
        'strain' => ['s.uuid', 's.name'],
        'fungusSpecies' => ['f.uuid', 'f.code'],
        'woodSpecies' => ['w.uuid', 'w.code'],
        'zone' => ['z.uuid', 'z.name'],
        'month' => ["to_char(h.harvested_at, 'YYYY-MM')", "to_char(h.harvested_at, 'YYYY-MM')"],
    ];

    public function __construct(
        private Connection $connection,
        private Security $security,
    ) {
    }

    /**
     * @return list<HarvestStat>
     */
    public function provide(Operation $operation, array $uriVariables = [], array $context = []): array
    {
        $owner = $this->security->getUser();
        if (!$owner instanceof Person) {
            return [];
        }

        $filters = $context['filters'] ?? [];
        $groupBy = (string) $filters['groupBy'];
        [$key, $label] = self::KEY_AND_LABEL[$groupBy];

        $where = 'z.owner_id = :owner';
        $parameters = ['owner' => $owner->getId()];
        if (isset($filters['from'])) {
            $where .= ' AND h.harvested_at >= CAST(:from AS date)';
            $parameters['from'] = (string) $filters['from'];
        }
        if (isset($filters['to'])) {
            $where .= ' AND h.harvested_at <= CAST(:to AS date)';
            $parameters['to'] = (string) $filters['to'];
        }

        // Months in calendar order; any other group biggest first, then by key so that the
        // order is stable. A log has one inoculation at most: the joins never repeat a harvest.
        $order = 'month' === $groupBy ? 'key' : 'total_grams DESC, key';

        $rows = $this->connection->executeQuery(<<<SQL
            SELECT {$key} AS key, {$label} AS label, SUM(h.weight_grams) AS total_grams, COUNT(h.id) AS harvest_count
            FROM harvest h
            INNER JOIN mushroom_log l ON l.id = h.mushroom_log_id
            INNER JOIN zone z ON z.id = l.zone_id
            LEFT JOIN wood_species w ON w.id = l.wood_species_id
            LEFT JOIN inoculation i ON i.mushroom_log_id = l.id
            LEFT JOIN strain s ON s.id = i.strain_id
            LEFT JOIN fungus_species f ON f.id = s.fungus_species_id
            WHERE {$where}
            GROUP BY 1, 2
            ORDER BY {$order}
            SQL, $parameters)->fetchAllAssociative();

        return array_map(static fn (array $row): HarvestStat => new HarvestStat(
            key: null === $row['key'] ? null : (string) $row['key'],
            label: null === $row['label'] ? null : (string) $row['label'],
            totalGrams: (int) $row['total_grams'],
            harvestCount: (int) $row['harvest_count'],
        ), $rows);
    }
}
