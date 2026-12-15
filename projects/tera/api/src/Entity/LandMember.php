<?php

namespace App\Entity;

use App\Repository\LandMemberRepository;
use App\Security\Interface\LandAwareInterface;
use App\Security\Interface\PermissionHolder;
use App\Validator\LandRolesBelongToLand;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Lychen\UtilModel\Abstract\AbstractIdOrmAndUuidApiIdentified;
use Symfony\Component\Uid\Uuid;

#[ORM\Entity(repositoryClass: LandMemberRepository::class)]
#[ORM\HasLifecycleCallbacks]
#[LandRolesBelongToLand]
class LandMember extends AbstractIdOrmAndUuidApiIdentified implements LandAwareInterface, PermissionHolder
{
    #[ORM\Column(type: Types::DATETIME_UTC_IMMUTABLE)]
    private \DateTimeImmutable $joinedAt;

    #[ORM\Column]
    private bool $owner = false;

    #[ORM\ManyToOne(inversedBy: 'landMembers')]
    #[ORM\JoinColumn(nullable: false)]
    private Land $land;

    #[ORM\ManyToOne(inversedBy: 'landMembers')]
    #[ORM\JoinColumn(nullable: false)]
    private Person $person;

    #[ORM\OneToOne(mappedBy: 'landMember', cascade: ['persist', 'remove'])]
    private ?LandMemberSetting $landMemberSetting = null;

    /**
     * @var Collection<int, LandRole>
     */
    #[ORM\ManyToMany(targetEntity: LandRole::class, inversedBy: 'landMembers')]
    private Collection $landRoles;

    public function __construct(?Uuid $uuid = null)
    {
        parent::__construct($uuid);
        $this->setLandMemberSetting(new LandMemberSetting());
        $this->landRoles = new ArrayCollection();
    }

    public function getJoinedAt(): ?\DateTimeImmutable
    {
        return $this->joinedAt ?? null;
    }

    public function setJoinedAt(\DateTimeImmutable $joinedAt): static
    {
        $this->joinedAt = $joinedAt;

        return $this;
    }

    #[ORM\PrePersist]
    public function setJoinedAtValue(): void
    {
        $this->joinedAt = new \DateTimeImmutable();
    }

    public function isOwner(): ?bool
    {
        return $this->owner;
    }

    public function setOwner(bool $owner): static
    {
        $this->owner = $owner;

        return $this;
    }

    public function getLand(): ?Land
    {
        return $this->land ?? null;
    }

    public function setLand(?Land $land): static
    {
        // Null (from Land::removeLandMember()) leaves it unset, as Doctrine does for a NOT NULL column.
        if (null === $land) {
            unset($this->land);
        } else {
            $this->land = $land;
        }

        return $this;
    }

    public function getPerson(): ?Person
    {
        return $this->person ?? null;
    }

    public function setPerson(?Person $person): static
    {
        // Null (from Person::removeLandMember()) leaves it unset, as Doctrine does for a NOT NULL column.
        if (null === $person) {
            unset($this->person);
        } else {
            $this->person = $person;
        }

        return $this;
    }

    public function getLandMemberSetting(): ?LandMemberSetting
    {
        return $this->landMemberSetting;
    }

    public function setLandMemberSetting(LandMemberSetting $landMemberSetting): static
    {
        // set the owning side of the relation if necessary
        if ($landMemberSetting->getLandMember() !== $this) {
            $landMemberSetting->setLandMember($this);
        }

        $this->landMemberSetting = $landMemberSetting;

        return $this;
    }

    public function removeLandRole(LandRole $landRole): static
    {
        $this->landRoles->removeElement($landRole);

        return $this;
    }

    public function getPermissions(): array
    {
        $roles = $this->getLandRoles();
        $effectiveRights = [];
        foreach ($roles as $role) {
            if ($role->getPermissions()) {
                $effectiveRights = array_merge($effectiveRights, $role->getPermissions());
            }
        }

        return array_values(array_unique($effectiveRights));
    }

    /**
     * @return Collection<int, LandRole>
     */
    public function getLandRoles(): Collection
    {
        return $this->landRoles;
    }

    /**
     * @param Collection<int, LandRole> $landRoles
     */
    public function setLandRoles(Collection $landRoles): static
    {
        foreach ($landRoles as $landRole) {
            $this->addLandRole($landRole);
        }

        return $this;
    }

    public function addLandRole(LandRole $landRole): static
    {
        if (!$this->landRoles->contains($landRole)) {
            $this->landRoles->add($landRole);
        }

        return $this;
    }
}
