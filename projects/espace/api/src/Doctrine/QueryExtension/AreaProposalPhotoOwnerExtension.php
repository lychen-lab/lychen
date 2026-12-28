<?php

namespace App\Doctrine\QueryExtension;

use ApiPlatform\Doctrine\Orm\Extension\QueryCollectionExtensionInterface;
use ApiPlatform\Doctrine\Orm\Extension\QueryItemExtensionInterface;
use ApiPlatform\Doctrine\Orm\Util\QueryNameGeneratorInterface;
use ApiPlatform\Metadata\Operation;
use App\Entity\AreaProposalPhoto;
use App\Entity\Person;
use Doctrine\ORM\QueryBuilder;
use Symfony\Bundle\SecurityBundle\Security;

/**
 * A photo, as a resource of its own, is its proposal's owner's only: anyone else gets a 404, as
 * for a listing they may not reach (AreaVisibilityExtension). The others see the ready photos
 * through the proposal.
 */
final readonly class AreaProposalPhotoOwnerExtension implements QueryCollectionExtensionInterface, QueryItemExtensionInterface
{
    public function __construct(private Security $security)
    {
    }

    public function applyToCollection(QueryBuilder $queryBuilder, QueryNameGeneratorInterface $queryNameGenerator, string $resourceClass, ?Operation $operation = null, array $context = []): void
    {
        $this->restrict($queryBuilder, $queryNameGenerator, $resourceClass);
    }

    public function applyToItem(QueryBuilder $queryBuilder, QueryNameGeneratorInterface $queryNameGenerator, string $resourceClass, array $identifiers, ?Operation $operation = null, array $context = []): void
    {
        $this->restrict($queryBuilder, $queryNameGenerator, $resourceClass);
    }

    private function restrict(QueryBuilder $queryBuilder, QueryNameGeneratorInterface $queryNameGenerator, string $resourceClass): void
    {
        if (AreaProposalPhoto::class !== $resourceClass) {
            return;
        }

        $user = $this->security->getUser();
        if (!$user instanceof Person) {
            $queryBuilder->andWhere('1 = 0');

            return;
        }

        $alias = $queryBuilder->getRootAliases()[0];
        $proposal = $queryNameGenerator->generateJoinAlias('proposal');
        $owner = $queryNameGenerator->generateParameterName('owner');
        $queryBuilder
            ->innerJoin(\sprintf('%s.proposal', $alias), $proposal)
            ->andWhere(\sprintf('%s.proposer = :%s', $proposal, $owner))
            ->setParameter($owner, $user);
    }
}
