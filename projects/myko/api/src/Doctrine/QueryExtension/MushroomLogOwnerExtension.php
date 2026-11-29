<?php

namespace App\Doctrine\QueryExtension;

use ApiPlatform\Doctrine\Orm\Extension\QueryCollectionExtensionInterface;
use ApiPlatform\Doctrine\Orm\Extension\QueryItemExtensionInterface;
use ApiPlatform\Doctrine\Orm\Util\QueryNameGeneratorInterface;
use ApiPlatform\Metadata\Operation;
use App\Entity\MushroomLog;
use App\Entity\Person;
use Doctrine\ORM\QueryBuilder;
use Symfony\Bundle\SecurityBundle\Security;

/**
 * Restricts mushroom logs to those in the current person's zones (a log has no owner of its
 * own), for every operation: reads, updates and deletions. The restriction is applied in SQL,
 * so another person's log answers 404 instead of revealing that it exists. It also fetch-joins
 * the inoculation and its strain, which the resource exposes.
 */
final readonly class MushroomLogOwnerExtension implements QueryCollectionExtensionInterface, QueryItemExtensionInterface
{
    public function __construct(private Security $security)
    {
    }

    public function applyToCollection(QueryBuilder $queryBuilder, QueryNameGeneratorInterface $queryNameGenerator, string $resourceClass, ?Operation $operation = null, array $context = []): void
    {
        $this->restrictToOwner($queryBuilder, $queryNameGenerator, $resourceClass);
    }

    public function applyToItem(QueryBuilder $queryBuilder, QueryNameGeneratorInterface $queryNameGenerator, string $resourceClass, array $identifiers, ?Operation $operation = null, array $context = []): void
    {
        $this->restrictToOwner($queryBuilder, $queryNameGenerator, $resourceClass);
    }

    private function restrictToOwner(QueryBuilder $queryBuilder, QueryNameGeneratorInterface $queryNameGenerator, string $resourceClass): void
    {
        if (MushroomLog::class !== $resourceClass) {
            return;
        }

        $owner = $this->security->getUser();
        if (!$owner instanceof Person) {
            $queryBuilder->andWhere('1 = 0');

            return;
        }

        $alias = $queryBuilder->getRootAliases()[0];
        $zone = $queryNameGenerator->generateJoinAlias('zone');
        $parameter = $queryNameGenerator->generateParameterName('owner');
        $inoculation = $queryNameGenerator->generateJoinAlias('inoculation');
        $strain = $queryNameGenerator->generateJoinAlias('strain');
        $queryBuilder
            ->innerJoin(\sprintf('%s.zone', $alias), $zone)
            ->andWhere(\sprintf('%s.owner = :%s', $zone, $parameter))
            ->setParameter($parameter, $owner)
            // The resource exposes the inoculation and its strain: one query for all the logs.
            ->leftJoin(\sprintf('%s.inoculation', $alias), $inoculation)
            ->leftJoin(\sprintf('%s.strain', $inoculation), $strain)
            ->addSelect($inoculation, $strain);
    }
}
