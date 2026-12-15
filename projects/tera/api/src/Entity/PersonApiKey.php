<?php

namespace App\Entity;

use App\Repository\PersonApiKeyRepository;
use App\Security\Interface\PermissionHolder;
use App\Security\JWT\JWTPayloadable;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Lychen\UtilModel\Abstract\AbstractIdOrmAndUuidApiIdentified;
use Lychen\UtilModel\Trait\CreatedAtTrait;
use Symfony\Component\Security\Core\User\UserInterface;

#[ORM\Entity(repositoryClass: PersonApiKeyRepository::class)]
#[ORM\HasLifecycleCallbacks]
class PersonApiKey extends AbstractIdOrmAndUuidApiIdentified implements PermissionHolder, UserInterface, JWTPayloadable
{
    use CreatedAtTrait;

    public const string PREFIX = 'tera-person_';

    /**
     * @phpstan-var array<string>|null
     */
    #[ORM\Column(nullable: true, options: ['jsonb' => true])]
    private ?array $permissions = [];

    #[ORM\ManyToOne(inversedBy: 'personApiKeys')]
    #[ORM\JoinColumn(nullable: false)]
    private Person $person;

    #[ORM\Column(type: Types::DATETIME_UTC_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $lastUsedDate = null;

    #[ORM\Column(length: 255)]
    private string $name;

    #[ORM\Column(length: 255)]
    private string $jti;

    private ?string $token = null;

    #[ORM\Column(type: Types::DATETIME_UTC_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $expirationDate = null;

    public function getPerson(): ?Person
    {
        return $this->person ?? null;
    }

    public function setPerson(?Person $person): static
    {
        // Null (from Person::removePersonApiKey()) leaves it unset, as Doctrine does for a NOT NULL column.
        if (null === $person) {
            unset($this->person);
        } else {
            $this->person = $person;
        }

        return $this;
    }

    public function getRoles(): array
    {
        return [];
    }

    public function eraseCredentials(): void
    {
    }

    public function getJWTPayload(): array
    {
        return [
            'sub' => 'PersonApiKey',
            'name' => $this->getName(),
            'aud' => 'tera',
            'jti' => $this->getJti(),
            'exp' => $this->getExpirationDate()?->getTimestamp(),
        ];
    }

    public function getName(): ?string
    {
        return $this->name ?? null;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getJti(): string
    {
        return $this->jti;
    }

    public function setJti(string $jti): static
    {
        $this->jti = $jti;

        return $this;
    }

    public function getExpirationDate(): ?\DateTimeImmutable
    {
        return $this->expirationDate;
    }

    public function setExpirationDate(?\DateTimeImmutable $expirationDate): static
    {
        $this->expirationDate = $expirationDate;

        return $this;
    }

    public function getUserIdentifier(): string
    {
        return $this->uuid->toRfc4122();
    }

    public function getPermissions(): array
    {
        return $this->permissions ?? [];
    }

    /**
     * @phpstan-param array<string>|null $permissions
     */
    public function setPermissions(?array $permissions): static
    {
        $this->permissions = $permissions;

        return $this;
    }

    public function getLastUsedDate(): ?\DateTimeInterface
    {
        return $this->lastUsedDate;
    }

    public function setLastUsedDate(?\DateTimeInterface $lastUsedDate): static
    {
        $this->lastUsedDate = $lastUsedDate;

        return $this;
    }

    /**
     * The key itself, prefixed: known only to the request creating it (the encoded JWT is never
     * stored, JWTPayloadableGenerateListener sets it on persist), null once read again.
     */
    public function getToken(): ?string
    {
        return null === $this->token ? null : self::PREFIX.$this->token;
    }

    public function setToken(?string $token): static
    {
        $this->token = $token;

        return $this;
    }
}
