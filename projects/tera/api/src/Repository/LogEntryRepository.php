<?php

namespace App\Repository;

use App\Entity\LogEntry;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepositoryInterface;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Mapping\ClassMetadata;
use Gedmo\Loggable\Entity\Repository\LogEntryRepository as GedmoLogEntryRepository;

/**
 * Gedmo's repository: getLogEntries($entity) gives its history, last change first, and
 * revert($entity, $version) puts its versioned fields back as they were, to be flushed.
 *
 * @extends GedmoLogEntryRepository<object>
 */
class LogEntryRepository extends GedmoLogEntryRepository implements ServiceEntityRepositoryInterface
{
    public function __construct(EntityManagerInterface $entityManager)
    {
        // Gedmo types it for its own entries, but only reads the fields of a LogEntryInterface.
        // @phpstan-ignore argument.type
        parent::__construct($entityManager, $entityManager->getClassMetadata(LogEntry::class));
    }

    /**
     * The reverse of LoggableListener::getObjectChangeSetData(): from the column's value to PHP's.
     */
    protected function mapValue(ClassMetadata $objectMeta, $field, &$value): void
    {
        parent::mapValue($objectMeta, $field, $value);

        if ($objectMeta->hasField($field)) {
            $value = $this->getEntityManager()->getConnection()
                ->convertToPHPValue($value, $objectMeta->getTypeOfField($field) ?? Types::STRING);
        }
    }
}
