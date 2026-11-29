<?php

namespace App\Repository;

use App\Entity\MushroomLog;
use App\Entity\Zone;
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
     * The logs of the owner of the zone that have the label: the repository method of the
     * entity's UniqueEntity, which would otherwise look for the label in the zone only.
     *
     * @param array{label: string, zone: Zone} $criteria
     *
     * @return list<MushroomLog>
     */
    public function findByLabelOfZoneOwner(array $criteria): array
    {
        return $this->createQueryBuilder('log')
            ->join('log.zone', 'zone')
            ->where('log.label = :label')
            ->andWhere('zone.owner = :owner')
            ->setParameter('label', $criteria['label'])
            ->setParameter('owner', $criteria['zone']->getOwner())
            ->getQuery()
            ->getResult();
    }
}
