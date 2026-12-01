<?php

namespace App\Doctrine\Listener;

use Doctrine\Bundle\DoctrineBundle\Attribute\AsDoctrineListener;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Events;
use Gedmo\Loggable\LoggableListener as GedmoLoggableListener;
use Gedmo\Mapping\Driver\AttributeReader;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Contracts\Service\ResetInterface;

/**
 * Writes a LogEntry for each change of a #[Gedmo\Loggable] entity, in the transaction of the
 * change: one is never saved without the other.
 *
 * @extends GedmoLoggableListener<object>
 */
#[AsDoctrineListener(event: Events::loadClassMetadata)]
#[AsDoctrineListener(event: Events::onFlush)]
#[AsDoctrineListener(event: Events::postPersist)]
final class LoggableListener extends GedmoLoggableListener implements ResetInterface
{
    public function __construct(private readonly Security $security)
    {
        parent::__construct();

        $this->setAnnotationReader(new AttributeReader());
    }

    /**
     * Gedmo keeps the entries of the entities being inserted until they have an id, by object id.
     * After a failed insert they would stay in a FrankenPHP worker, and break the insert of any
     * entity of a later request that PHP gives the same object id.
     */
    public function reset(): void
    {
        $this->pendingLogEntryInserts = [];
        $this->pendingRelatedObjects = [];
    }

    /**
     * The user itself, not the person it acts for (BlameableActorProvider): a log entry names it
     * with a string, so it can tell an API key from its person, and name a land's key.
     */
    protected function getUsername(): ?string
    {
        return $this->security->getUser()?->getUserIdentifier();
    }

    /**
     * Each field as its column holds it, which JSON can store whatever its PHP type (a date, a
     * uuid…). LogEntryRepository::mapValue() does the reverse.
     */
    protected function getObjectChangeSetData($ea, $object, $logEntry): array
    {
        $data = parent::getObjectChangeSetData($ea, $object, $logEntry);

        $entityManager = $ea->getObjectManager();
        \assert($entityManager instanceof EntityManagerInterface);
        $metadata = $entityManager->getClassMetadata($object::class);

        foreach ($data as $field => $value) {
            // A relation is already the identifier of its entity
            if ($metadata->hasField($field)) {
                $data[$field] = $entityManager->getConnection()
                    ->convertToDatabaseValue($value, $metadata->getTypeOfField($field) ?? Types::STRING);
            }
        }

        return $data;
    }
}
