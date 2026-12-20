<?php

namespace App\Doctrine\Filter;

use ApiPlatform\Doctrine\Orm\Filter\FilterInterface;
use ApiPlatform\Doctrine\Orm\Util\QueryNameGeneratorInterface;
use ApiPlatform\Metadata\Operation;
use ApiPlatform\Metadata\Parameter;
use App\Api\Transform\CurrentParty;
use App\Entity\Person;
use Doctrine\ORM\QueryBuilder;
use Symfony\Bundle\SecurityBundle\Security;

/**
 * `role=owner`: the contacts the user received, on their proposals; `role=requester`: those
 * they asked for. Any other value, or none, keeps both.
 */
final readonly class AreaMatchRoleFilter implements FilterInterface
{
    public function __construct(private Security $security)
    {
    }

    public function apply(QueryBuilder $queryBuilder, QueryNameGeneratorInterface $queryNameGenerator, string $resourceClass, ?Operation $operation = null, array $context = []): void
    {
        $parameter = $context['parameter'] ?? null;
        $role = $parameter instanceof Parameter ? $parameter->getValue() : null;
        $user = $this->security->getUser();
        if (!$user instanceof Person || !\in_array($role, [CurrentParty::OWNER, CurrentParty::REQUESTER], true)) {
            return;
        }

        $root = $queryBuilder->getRootAliases()[0];
        $me = $queryNameGenerator->generateParameterName('role_me');
        $queryBuilder->setParameter($me, $user);
        if (CurrentParty::REQUESTER === $role) {
            $queryBuilder->andWhere(\sprintf('%s.requester = :%s', $root, $me));

            return;
        }

        $proposal = $queryNameGenerator->generateJoinAlias('role_proposal');
        $queryBuilder
            ->join(\sprintf('%s.proposal', $root), $proposal)
            ->andWhere(\sprintf('%s.proposer = :%s', $proposal, $me));
    }

    public function getDescription(string $resourceClass): array
    {
        return [];
    }
}
