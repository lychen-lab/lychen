<?php

namespace Lychen\Api\State;

use ApiPlatform\Doctrine\Orm\Extension\EagerLoadingExtension;
use ApiPlatform\Doctrine\Orm\Extension\PaginationExtension;
use ApiPlatform\Doctrine\Orm\Extension\QueryCollectionExtensionInterface;
use ApiPlatform\Doctrine\Orm\State\Options;
use ApiPlatform\Doctrine\Orm\Util\QueryNameGenerator;
use ApiPlatform\Metadata\HttpOperation;
use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ManagerRegistry;
use Lychen\Api\Output\Counts;

/**
 * Counts the items of a resource's collection by the value of one field of its entity (a
 * workflow place, say), under the collection's filters: the subtotals of a list, without
 * the list.
 *
 *     // After the plain #[Get], which IRIs are generated from.
 *     #[Get(
 *         uriTemplate: '/area_proposals/place_counts',
 *         routePriority: 1,
 *         options: ['countBy' => 'place'],
 *         parameters: [ the list's filters, but the one on the field counted by ],
 *         output: Counts::class,
 *         map: false,
 *         provider: CountByProvider::class,
 *     )]
 *
 * The query is built as API Platform's Doctrine collection provider builds the list's: the
 * same query extensions run, the operation's parameters (filters) included, so the counts
 * only reach what the list would show. Then it is grouped by the field instead of paged.
 *
 * - routePriority: 1: the route is matched before /area_proposals/{uuid}, declared first.
 * - options: `countBy` names the field of the entity, a column of strings of its own.
 * - parameters: declare the list's filters again. Leave out the one on the counted field:
 *   it would keep a single count, where a client wants every value's (the tabs of a list).
 * - map: false: the counts are not a mapped representation of the entity.
 *
 * @implements ProviderInterface<Counts>
 */
final readonly class CountByProvider implements ProviderInterface
{
    /**
     * @param iterable<QueryCollectionExtensionInterface> $collectionExtensions the Doctrine ORM collection extensions, in API Platform's order
     */
    public function __construct(
        private ManagerRegistry $managerRegistry,
        private iterable $collectionExtensions,
    ) {
    }

    public function provide(Operation $operation, array $uriVariables = [], array $context = []): Counts
    {
        $field = $operation instanceof HttpOperation ? $operation->getOptions()['countBy'] ?? null : null;
        if (!\is_string($field) || '' === $field) {
            throw new \LogicException(\sprintf('The "%s" operation must name the field it counts by: options: [\'countBy\' => ...].', $operation->getName()));
        }

        $stateOptions = $operation->getStateOptions();
        $entityClass = $stateOptions instanceof Options ? $stateOptions->getEntityClass() : null;
        if (null === $entityClass || !class_exists($entityClass)) {
            throw new \LogicException(\sprintf('The "%s" operation must name its entity: stateOptions: new Options(entityClass: ...) on its resource.', $operation->getName()));
        }

        $manager = $this->managerRegistry->getManagerForClass($entityClass);
        if (!$manager instanceof EntityManagerInterface) {
            throw new \LogicException(\sprintf('No Doctrine ORM entity manager handles "%s".', $entityClass));
        }

        if (!$manager->getClassMetadata($entityClass)->hasField($field)) {
            throw new \LogicException(\sprintf('"%s" has no field "%s" to count by: name a column of the entity itself.', $entityClass, $field));
        }

        // The alias of API Platform's collection provider: the extensions read the root alias.
        $queryBuilder = $manager->getRepository($entityClass)->createQueryBuilder('o');
        $queryNameGenerator = new QueryNameGenerator();

        foreach ($this->collectionExtensions as $extension) {
            // Paging would cut the groups off, and eager loading select relations a GROUP BY refuses.
            if ($extension instanceof PaginationExtension || $extension instanceof EagerLoadingExtension) {
                continue;
            }

            $extension->applyToCollection($queryBuilder, $queryNameGenerator, $entityClass, $operation, $context);
        }

        /** @var list<array{value: mixed, total: int|string}> $rows */
        $rows = $queryBuilder
            // DISTINCT: a filter on a collection (`activities.code`) joins one row per match.
            ->select(\sprintf('o.%1$s AS value, COUNT(DISTINCT o) AS total', $field))
            // A sort (`order[createdAt]`, the default order) is not grouped, which SQL refuses.
            ->resetDQLPart('orderBy')
            ->groupBy(\sprintf('o.%s', $field))
            ->getQuery()
            ->getArrayResult();

        $counts = [];
        foreach ($rows as $row) {
            $counts[self::key($row['value'], $field)] = (int) $row['total'];
        }
        ksort($counts, \SORT_STRING);

        return new Counts(counts: $counts, total: array_sum($counts));
    }

    /**
     * A string, or a string-backed enum: PHP turns a numeric key into an integer, and
     * integer keys from 0 would come out as a JSON list rather than an object.
     */
    private static function key(mixed $value, string $field): string
    {
        $value = $value instanceof \BackedEnum ? $value->value : $value;

        return match (true) {
            null === $value => '',
            \is_string($value) && !is_numeric($value) => $value,
            default => throw new \LogicException(\sprintf('Cannot count by "%s": a %s value is no key, count by a column of non-numeric strings (a workflow place, a string-backed enum).', $field, get_debug_type($value))),
        };
    }
}
