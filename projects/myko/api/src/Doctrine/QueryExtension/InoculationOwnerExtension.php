<?php

namespace App\Doctrine\QueryExtension;

use ApiPlatform\Doctrine\Orm\Extension\QueryCollectionExtensionInterface;
use ApiPlatform\Doctrine\Orm\Extension\QueryItemExtensionInterface;
use ApiPlatform\Doctrine\Orm\Util\QueryNameGeneratorInterface;
use ApiPlatform\Metadata\Operation;
use App\Entity\Inoculation;
use App\Entity\Person;
use Doctrine\ORM\QueryBuilder;
use Symfony\Bundle\SecurityBundle\Security;

/**
 * Restricts inoculations to those of the logs in the current person's zones (an inoculation has
 * no owner of its own), for every operation: reads, updates and deletions. The restriction is
 * applied in SQL, so another person's inoculation answers 404 instead of revealing that it exists.
 */
final readonly class InoculationOwnerExtension implements QueryCollectionExtensionInterface, QueryItemExtensionInterface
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
        if (Inoculation::class !== $resourceClass) {
            return;
        }

        $owner = $this->security->getUser();
        if (!$owner instanceof Person) {
            $queryBuilder->andWhere('1 = 0');

            return;
        }

        $alias = $queryBuilder->getRootAliases()[0];
        $log = $queryNameGenerator->generateJoinAlias('mushroomLog');
        $zone = $queryNameGenerator->generateJoinAlias('zone');
        $parameter = $queryNameGenerator->generateParameterName('owner');
        $queryBuilder
            ->innerJoin(\sprintf('%s.mushroomLog', $alias), $log)
            ->innerJoin(\sprintf('%s.zone', $log), $zone)
            ->andWhere(\sprintf('%s.owner = :%s', $zone, $parameter))
            ->setParameter($parameter, $owner);
    }
}
