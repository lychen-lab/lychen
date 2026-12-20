<?php

namespace App\Doctrine\Filter;

use ApiPlatform\Doctrine\Orm\Filter\FilterInterface;
use ApiPlatform\Doctrine\Orm\Util\QueryNameGeneratorInterface;
use ApiPlatform\Metadata\Exception\InvalidArgumentException;
use ApiPlatform\Metadata\Operation;
use ApiPlatform\Metadata\Parameter;
use Doctrine\ORM\QueryBuilder;
use Symfony\Bundle\SecurityBundle\Security;

/**
 * `?mine=true`: keeps what the current user owns, the parameter's `property` naming the
 * owner association; `?mine=false`: leaves it out (a moderator's queue, which only holds
 * what they may decide on). Any other value leaves the collection as it is.
 *
 *     'mine' => new QueryParameter(
 *         schema: ['type' => 'boolean'],
 *         filter: MineFilter::class,
 *         property: 'proposer',
 *     )
 */
final readonly class MineFilter implements FilterInterface
{
    public function __construct(private Security $security)
    {
    }

    public function apply(QueryBuilder $queryBuilder, QueryNameGeneratorInterface $queryNameGenerator, string $resourceClass, ?Operation $operation = null, array $context = []): void
    {
        $parameter = $context['parameter'] ?? null;
        if (!$parameter instanceof Parameter) {
            return;
        }

        $mine = self::toBool($parameter->getValue());
        if (null === $mine) {
            return;
        }

        $property = $parameter->getProperty() ?? throw new InvalidArgumentException(\sprintf('The filter parameter with key "%s" must specify a property: the owner association.', $parameter->getKey()));

        $user = $this->security->getUser();
        if (null === $user) {
            // Nobody owns anything: nothing is theirs, nothing is to leave out.
            if ($mine) {
                $queryBuilder->andWhere('1 = 0');
            }

            return;
        }

        $parameterName = $queryNameGenerator->generateParameterName($property);
        $queryBuilder
            ->andWhere(\sprintf('%s.%s %s :%s', $queryBuilder->getRootAliases()[0], $property, $mine ? '=' : '!=', $parameterName))
            ->setParameter($parameterName, $user);
    }

    /**
     * true or false as the query writes them (`true`, `1`, `false`, `0`…), null for anything
     * else, an empty value included: only an explicit value filters.
     */
    private static function toBool(mixed $value): ?bool
    {
        if (\is_bool($value)) {
            return $value;
        }
        if (!\is_string($value) && !\is_int($value) || '' === $value) {
            return null;
        }

        return filter_var($value, \FILTER_VALIDATE_BOOL, \FILTER_NULL_ON_FAILURE);
    }

    public function getDescription(string $resourceClass): array
    {
        return [];
    }
}
