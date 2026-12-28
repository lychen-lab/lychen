<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Patch;
use ApiPlatform\Metadata\Post;
use App\Repository\MaturityRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Lychen\UtilModel\Abstract\AbstractIdOrmAndUuidApiIdentified;
use Lychen\UtilModel\Trait\CreatedAtTrait;
use Lychen\UtilModel\Trait\UpdatedAtTrait;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Uid\Uuid;

#[ORM\Entity(repositoryClass: MaturityRepository::class)]
#[ApiResource]
#[Post(
    normalizationContext   : ['groups' => ['maturity:post', 'maturity:post:output']],
    denormalizationContext : ['groups' => ['maturity:post', 'maturity:post:input']]
)]
#[Patch(
    normalizationContext  : ['groups' => ['maturity:patch', 'maturity:patch:output']],
    denormalizationContext: ['groups' => ['maturity:patch', 'maturity:patch:input']]
)]
#[Delete()]
#[Get(normalizationContext: ['groups' => ['maturity:get']])]
#[GetCollection(
    normalizationContext: ['groups' => ['maturity:collection']],
)]
class Maturity extends AbstractIdOrmAndUuidApiIdentified
{
    use CreatedAtTrait;
    use UpdatedAtTrait;

    #[Groups(['maturity:get'])]
    #[ORM\Column(length: 100, unique: true)]
    private string $code;

    /**
     * @var Collection<int, Cultivation>
     */
    #[ORM\OneToMany(targetEntity: Cultivation::class, mappedBy: 'maturity')]
    private Collection $cultivations;

    public function __construct()
    {
        parent::__construct();
        $this->cultivations = new ArrayCollection();
    }

    #[Groups(['maturity:get', 'maturity:collection', 'maturity:post:output', 'maturity:patch:output'])]
    public function getUuid(): Uuid
    {
        return parent::getUuid();
    }

    public function getCode(): ?string
    {
        return $this->code ?? null;
    }

    public function setCode(string $code): static
    {
        $this->code = $code;

        return $this;
    }

    #[Groups(['maturity:get'])]
    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    #[Groups(['maturity:get'])]
    public function getUpdatedAt(): \DateTimeInterface
    {
        return $this->updatedAt;
    }

    /**
     * @return Collection<int, Cultivation>
     */
    public function getCultivations(): Collection
    {
        return $this->cultivations;
    }

    public function addCultivation(Cultivation $cultivation): static
    {
        if (!$this->cultivations->contains($cultivation)) {
            $this->cultivations->add($cultivation);
            $cultivation->setMaturity($this);
        }

        return $this;
    }

    public function removeCultivation(Cultivation $cultivation): static
    {
        // The inverse side only: cultivation keeps its owner (a NOT NULL column) until it is given another one.
        $this->cultivations->removeElement($cultivation);

        return $this;
    }
}
