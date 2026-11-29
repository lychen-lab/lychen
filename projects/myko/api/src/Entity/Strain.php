<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Lychen\UtilModel\Abstract\AbstractIdOrmAndUuidApiIdentified;
use Lychen\UtilModel\Trait\CreatedAtTrait;
use Lychen\UtilModel\Trait\UpdatedAtTrait;

/**
 * A strain of one person (e.g. M3782, bought from a supplier): the culture they inoculate logs
 * with. $owner is set on creation by StrainLinkOwnerListener, never from an input.
 */
#[ORM\Entity]
#[ORM\HasLifecycleCallbacks]
class Strain extends AbstractIdOrmAndUuidApiIdentified
{
    use CreatedAtTrait;
    use UpdatedAtTrait;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private FungusSpecies $fungusSpecies;

    #[ORM\Column(length: 255)]
    private string $name;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $supplier = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $notes = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private Person $owner;

    public function getFungusSpecies(): FungusSpecies
    {
        return $this->fungusSpecies;
    }

    public function setFungusSpecies(FungusSpecies $fungusSpecies): static
    {
        $this->fungusSpecies = $fungusSpecies;

        return $this;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getSupplier(): ?string
    {
        return $this->supplier;
    }

    public function setSupplier(?string $supplier): static
    {
        $this->supplier = $supplier;

        return $this;
    }

    public function getNotes(): ?string
    {
        return $this->notes;
    }

    public function setNotes(?string $notes): static
    {
        $this->notes = $notes;

        return $this;
    }

    public function getOwner(): ?Person
    {
        return $this->owner ?? null;
    }

    public function setOwner(Person $owner): static
    {
        $this->owner = $owner;

        return $this;
    }
}
