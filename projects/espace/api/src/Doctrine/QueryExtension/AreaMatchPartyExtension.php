<?php

namespace App\Doctrine\QueryExtension;

use ApiPlatform\Doctrine\Orm\Extension\QueryCollectionExtensionInterface;
use ApiPlatform\Doctrine\Orm\Extension\QueryItemExtensionInterface;
use ApiPlatform\Doctrine\Orm\Util\QueryNameGeneratorInterface;
use ApiPlatform\Metadata\HttpOperation;
use ApiPlatform\Metadata\Operation;
use App\Api\Transform\CurrentParty;
use App\Entity\AreaMatch;
use App\Entity\AreaMatchMessage;
use App\Entity\Person;
use Doctrine\ORM\QueryBuilder;
use Symfony\Bundle\SecurityBundle\Security;

/**
 * Restricts contacts and their messages to their two parties, in SQL: anyone else gets a 404,
 * never a 403, as for the listings. An operation whose `party` option names one side reaches
 * that side's contacts only (the owner accepts or declines, the requester cancels or agrees): the
 * other party gets a 404 too.
 */
final readonly class AreaMatchPartyExtension implements QueryCollectionExtensionInterface, QueryItemExtensionInterface
{
    /** The option of an operation that one side only reaches: CurrentParty::OWNER or ::REQUESTER. */
    public const string PARTY = 'party';

    public function __construct(private Security $security)
    {
    }

    public function applyToCollection(QueryBuilder $queryBuilder, QueryNameGeneratorInterface $queryNameGenerator, string $resourceClass, ?Operation $operation = null, array $context = []): void
    {
        $this->restrict($queryBuilder, $queryNameGenerator, $resourceClass, $operation);
    }

    public function applyToItem(QueryBuilder $queryBuilder, QueryNameGeneratorInterface $queryNameGenerator, string $resourceClass, array $identifiers, ?Operation $operation = null, array $context = []): void
    {
        $this->restrict($queryBuilder, $queryNameGenerator, $resourceClass, $operation);
    }

    private function restrict(QueryBuilder $queryBuilder, QueryNameGeneratorInterface $queryNameGenerator, string $resourceClass, ?Operation $operation): void
    {
        if (AreaMatch::class !== $resourceClass && AreaMatchMessage::class !== $resourceClass) {
            return;
        }

        $user = $this->security->getUser();
        if (!$user instanceof Person) {
            $queryBuilder->andWhere('1 = 0');

            return;
        }

        $root = $queryBuilder->getRootAliases()[0];
        $match = $root;
        if (AreaMatchMessage::class === $resourceClass) {
            $match = $queryNameGenerator->generateJoinAlias('match');
            $queryBuilder->join(\sprintf('%s.match', $root), $match);
        }
        $proposal = $queryNameGenerator->generateJoinAlias('proposal');
        $queryBuilder->join(\sprintf('%s.proposal', $match), $proposal);

        $me = $queryNameGenerator->generateParameterName('me');
        $queryBuilder->setParameter($me, $user);
        $isRequester = \sprintf('%s.requester = :%s', $match, $me);
        $isOwner = \sprintf('%s.proposer = :%s', $proposal, $me);

        $party = $operation instanceof HttpOperation ? ($operation->getOptions()[self::PARTY] ?? null) : null;
        $queryBuilder->andWhere(match ($party) {
            CurrentParty::OWNER => $isOwner,
            CurrentParty::REQUESTER => $isRequester,
            default => $queryBuilder->expr()->orX($isRequester, $isOwner),
        });
    }
}
