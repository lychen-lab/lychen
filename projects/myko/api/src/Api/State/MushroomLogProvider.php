<?php

namespace App\Api\State;

use ApiPlatform\Metadata\CollectionOperationInterface;
use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Entity\MushroomLog;
use Doctrine\DBAL\ArrayParameterType;
use Doctrine\DBAL\Connection;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

/**
 * Reads mushroom logs with the Doctrine providers (MushroomLogOwnerExtension applies), then gives
 * them their harvest totals: one more query for the item or the whole page, a SUM and a COUNT
 * grouped by log, so a page of logs costs the same number of queries whatever its size. A log
 * without harvests keeps 0 and 0.
 *
 * @implements ProviderInterface<MushroomLog>
 */
final readonly class MushroomLogProvider implements ProviderInterface
{
    /**
     * @param ProviderInterface<object> $itemProvider
     * @param ProviderInterface<object> $collectionProvider
     */
    public function __construct(
        #[Autowire(service: 'api_platform.doctrine.orm.state.item_provider')]
        private ProviderInterface $itemProvider,
        #[Autowire(service: 'api_platform.doctrine.orm.state.collection_provider')]
        private ProviderInterface $collectionProvider,
        private Connection $connection,
    ) {
    }

    public function provide(Operation $operation, array $uriVariables = [], array $context = []): object|array|null
    {
        if ($operation instanceof CollectionOperationInterface) {
            $logs = $this->collectionProvider->provide($operation, $uriVariables, $context);
            // The page's paginator keeps its results: iterating it here runs no query again.
            $this->addHarvestTotals(\is_iterable($logs) ? $logs : []);

            return $logs;
        }

        $log = $this->itemProvider->provide($operation, $uriVariables, $context);
        $this->addHarvestTotals([$log]);

        return $log;
    }

    /**
     * @param iterable<mixed> $logs
     */
    private function addHarvestTotals(iterable $logs): void
    {
        $logsById = [];
        foreach ($logs as $log) {
            if ($log instanceof MushroomLog) {
                $logsById[(int) $log->getId()] = $log;
            }
        }

        if ([] === $logsById) {
            return;
        }

        $totals = $this->connection->executeQuery(
            'SELECT mushroom_log_id, SUM(weight_grams) AS total_grams, COUNT(id) AS harvest_count
            FROM harvest
            WHERE mushroom_log_id IN (?)
            GROUP BY mushroom_log_id',
            [array_keys($logsById)],
            [ArrayParameterType::INTEGER],
        )->fetchAllAssociativeIndexed();

        foreach ($logsById as $id => $log) {
            $log->setHarvestTotals((int) ($totals[$id]['total_grams'] ?? 0), (int) ($totals[$id]['harvest_count'] ?? 0));
        }
    }
}
