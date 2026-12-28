<?php

namespace App\Repository;

use App\Entity\AreaMatch;
use App\Entity\AreaProposal;
use App\Entity\Person;
use App\Workflow\AreaMatch\AreaMatchWorkflow;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<AreaMatch>
 */
class AreaMatchRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, AreaMatch::class);
    }

    /** Whether this person's contact with this proposal is still going on. */
    public function hasActive(AreaProposal $proposal, Person $requester): bool
    {
        return null !== $this->createQueryBuilder('m')
            ->select('m.id')
            ->andWhere('m.proposal = :proposal')
            ->andWhere('m.requester = :requester')
            ->andWhere('m.place IN (:places)')
            ->setParameter('proposal', $proposal)
            ->setParameter('requester', $requester)
            ->setParameter('places', AreaMatchWorkflow::ACTIVE_PLACES)
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
    }

    /** How many contacts this person asked for since then. */
    public function countRequestedSince(Person $requester, \DateTimeImmutable $since): int
    {
        return (int) $this->createQueryBuilder('m')
            ->select('COUNT(m.id)')
            ->andWhere('m.requester = :requester')
            ->andWhere('m.createdAt >= :since')
            ->setParameter('requester', $requester)
            ->setParameter('since', $since, Types::DATETIME_UTC_IMMUTABLE)
            ->getQuery()
            ->getSingleScalarResult();
    }

    /**
     * The requests still unanswered past their deadline.
     *
     * @return list<AreaMatch>
     */
    public function findUnansweredBefore(\DateTimeImmutable $now): array
    {
        /* @var list<AreaMatch> */
        return $this->createQueryBuilder('m')
            ->andWhere('m.place = :requested')
            ->andWhere('m.respondBy <= :now')
            ->setParameter('requested', AreaMatchWorkflow::PLACE_REQUESTED)
            ->setParameter('now', $now, Types::DATETIME_UTC_IMMUTABLE)
            ->getQuery()
            ->getResult();
    }
}
