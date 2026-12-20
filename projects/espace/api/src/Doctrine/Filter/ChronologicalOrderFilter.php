<?php

namespace App\Doctrine\Filter;

use ApiPlatform\Doctrine\Orm\Filter\FilterInterface;
use ApiPlatform\Doctrine\Orm\Util\QueryNameGeneratorInterface;
use ApiPlatform\Metadata\Operation;
use ApiPlatform\Metadata\Parameter;
use Doctrine\ORM\QueryBuilder;

/**
 * `asc` or `desc`: by creation date, then by id, which breaks the ties of a date stored to the
 * second (two messages of the same second keep the order they were written in). API Platform's
 * SortFilter sorts on one field, and drops the operation's default order once it applies.
 */
final class ChronologicalOrderFilter implements FilterInterface
{
    public function apply(QueryBuilder $queryBuilder, QueryNameGeneratorInterface $queryNameGenerator, string $resourceClass, ?Operation $operation = null, array $context = []): void
    {
        $parameter = $context['parameter'] ?? null;
        $direction = $parameter instanceof Parameter ? strtolower((string) $parameter->getValue()) : null;
        if (!\in_array($direction, ['asc', 'desc'], true)) {
            return;
        }

        $root = $queryBuilder->getRootAliases()[0];
        $queryBuilder
            ->addOrderBy(\sprintf('%s.createdAt', $root), $direction)
            ->addOrderBy(\sprintf('%s.id', $root), $direction);
    }

    public function getDescription(string $resourceClass): array
    {
        return [];
    }
}
