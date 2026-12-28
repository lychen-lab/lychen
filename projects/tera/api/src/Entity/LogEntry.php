<?php

namespace App\Entity;

use App\Repository\LogEntryRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Loggable\LogEntryInterface;

/**
 * A change of a #[Gedmo\Loggable] entity, written by LoggableListener: who made it, when, and the
 * new value of each #[Gedmo\Versioned] field it changed. No foreign key, so that it outlives both
 * the entity and the user.
 *
 * Gedmo's own LogEntry does not work with DBAL 4, which removed the `array` type of its `data`,
 * and Doctrine does not let a subclass change the type of a field: this one stores it as JSON.
 *
 * @implements LogEntryInterface<object>
 */
#[ORM\Entity(repositoryClass: LogEntryRepository::class)]
#[ORM\Index(name: 'log_entry_object_idx', columns: ['object_class', 'object_id', 'version'])]
class LogEntry implements LogEntryInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    /**
     * @var self::ACTION_*
     */
    #[ORM\Column(length: 8)]
    private string $action; // @phpstan-ignore doctrine.columnType (LoggableListener only writes these)

    #[ORM\Column(type: Types::DATETIME_UTC_IMMUTABLE)]
    private \DateTimeImmutable $loggedAt;

    // Null until the entity being inserted has an id.
    #[ORM\Column(length: 64, nullable: true)]
    private ?string $objectId = null;

    /**
     * @var class-string
     */
    #[ORM\Column(length: 191)]
    private string $objectClass; // @phpstan-ignore doctrine.columnType (LoggableListener only writes these)

    #[ORM\Column]
    private int $version;

    /**
     * @var array<string, mixed>|null
     */
    #[ORM\Column(type: Types::JSON, nullable: true)]
    private ?array $data = null;

    // The identifier of the user: a person's Zitadel id, an API key's uuid, null without a user.
    #[ORM\Column(length: 191, nullable: true)]
    private ?string $username = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getAction(): string
    {
        return $this->action;
    }

    public function setAction(string $action): void
    {
        $this->action = $action;
    }

    public function getLoggedAt(): \DateTimeImmutable
    {
        return $this->loggedAt;
    }

    public function setLoggedAt(): void
    {
        $this->loggedAt = new \DateTimeImmutable();
    }

    public function getObjectId(): ?string
    {
        return $this->objectId;
    }

    public function setObjectId(string $objectId): void
    {
        $this->objectId = $objectId;
    }

    public function getObjectClass(): string
    {
        return $this->objectClass;
    }

    public function setObjectClass(string $objectClass): void
    {
        $this->objectClass = $objectClass;
    }

    public function getVersion(): int
    {
        return $this->version;
    }

    public function setVersion(int $version): void
    {
        $this->version = $version;
    }

    public function getData(): ?array
    {
        return $this->data;
    }

    public function setData(array $data): void
    {
        $this->data = $data;
    }

    public function getUsername(): ?string
    {
        return $this->username;
    }

    public function setUsername(?string $username): void
    {
        $this->username = $username;
    }
}
