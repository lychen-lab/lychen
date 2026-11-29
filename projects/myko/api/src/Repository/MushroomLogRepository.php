<?php

namespace App\Repository;

use App\Entity\MushroomLog;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<MushroomLog>
 */
class MushroomLogRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, MushroomLog::class);
    }

    /**
     * Whether another log of the same owner (the owner of the zone) already has this label.
     */
    public function labelIsTaken(MushroomLog $log): bool
    {
        $query = $this->createQueryBuilder('log')
            ->select('COUNT(log.id)')
            ->join('log.zone', 'zone')
            ->where('log.label = :label')
            ->andWhere('zone.owner = :owner')
            ->setParameter('label', $log->getLabel())
            ->setParameter('owner', $log->getZone()->getOwner());

        if (null !== $log->getId()) {
            $query->andWhere('log.id != :id')->setParameter('id', $log->getId());
        }

        return 0 < (int) $query->getQuery()->getSingleScalarResult();
    }
}
