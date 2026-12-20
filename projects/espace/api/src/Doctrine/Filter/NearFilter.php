<?php

namespace App\Doctrine\Filter;

use ApiPlatform\Doctrine\Orm\Filter\FilterInterface;
use ApiPlatform\Doctrine\Orm\Util\QueryNameGeneratorInterface;
use ApiPlatform\Metadata\Operation;
use ApiPlatform\Metadata\Parameter;
use App\Geocoding\Coordinates;
use Doctrine\ORM\QueryBuilder;

/**
 * `?near=45.76,4.83&radius=10`: only the listings whose public position (PublicLocation) lies
 * within `radius` km of the point, 10 when the query gives none. A listing without coordinates
 * is never near anything. The radius is the operation's `radius` parameter, which filters
 * nothing on its own.
 */
final readonly class NearFilter implements FilterInterface
{
    public const int DEFAULT_RADIUS_KM = 10;

    public function apply(QueryBuilder $queryBuilder, QueryNameGeneratorInterface $queryNameGenerator, string $resourceClass, ?Operation $operation = null, array $context = []): void
    {
        $parameter = $context['parameter'] ?? null;
        if (!$parameter instanceof Parameter) {
            return;
        }

        $point = Coordinates::fromString($parameter->getValue());
        if (null === $point) {
            return;
        }

        $alias = $queryBuilder->getRootAliases()[0];
        $latitude = $queryNameGenerator->generateParameterName('near_latitude');
        $longitude = $queryNameGenerator->generateParameterName('near_longitude');
        $radius = $queryNameGenerator->generateParameterName('near_radius');

        $queryBuilder
            ->andWhere(\sprintf('%1$s.latitude IS NOT NULL AND %1$s.longitude IS NOT NULL', $alias))
            ->andWhere(\sprintf('PUBLIC_DISTANCE_KM(%1$s.latitude, %1$s.longitude, :%2$s, :%3$s) <= :%4$s', $alias, $latitude, $longitude, $radius))
            ->setParameter($latitude, $point->latitude)
            ->setParameter($longitude, $point->longitude)
            ->setParameter($radius, self::radius($operation));
    }

    private static function radius(?Operation $operation): int
    {
        foreach ($operation?->getParameters() ?? [] as $parameter) {
            if ('radius' !== $parameter->getKey()) {
                continue;
            }
            $value = $parameter->getValue();
            if (is_numeric($value) && (int) $value > 0) {
                return (int) $value;
            }
        }

        return self::DEFAULT_RADIUS_KM;
    }

    public function getDescription(string $resourceClass): array
    {
        return [];
    }
}
