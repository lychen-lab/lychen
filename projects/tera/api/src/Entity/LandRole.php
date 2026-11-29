<?php

namespace App\Entity;

use App\Repository\LandRoleRepository;
use App\Security\Interface\LandAwareInterface;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;
use Lychen\UtilModel\Abstract\AbstractIdOrmAndUuidApiIdentified;
use Lychen\UtilModel\Trait\CreatedAtTrait;
use Lychen\UtilModel\Trait\PositionTrait;
use Lychen\UtilModel\Trait\UpdatedAtTrait;

#[ORM\Entity(repositoryClass: LandRoleRepository::class)]
#[ORM\HasLifecycleCallbacks]
class LandRole extends AbstractIdOrmAndUuidApiIdentified implements LandAwareInterface
{
    use CreatedAtTrait;
    use UpdatedAtTrait;
    use PositionTrait;

    #[ORM\Column(length: 255)]
    private string $name;

    #[Gedmo\SortableGroup()]
    #[ORM\ManyToOne(inversedBy: 'landRoles')]
    #[ORM\JoinColumn(nullable: false)]
    private Land $land;

    /**
     * @var Collection<int, LandMember>
     */
    #[ORM\ManyToMany(targetEntity: LandMember::class, mappedBy: 'landRoles')]
    private Collection $landMembers;

    /**
     * @phpstan-var array<string>|null
     */
    #[ORM\Column(nullable: true, options: ['jsonb' => true])]
    private ?array $permissions = null;

    public function __construct()
    {
        parent::__construct();
        $this->landMembers = new ArrayCollection();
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

    public function getLand(): ?Land
    {
        return $this->land ?? null;
    }

    public function setLand(?Land $land): static
    {
        // Null (from Land::removeLandRole()) leaves it unset, as Doctrine does for a NOT NULL column.
        if (null === $land) {
            unset($this->land);
        } else {
            $this->land = $land;
        }

        return $this;
    }

    /**
     * @return Collection<int, LandMember>
     */
    public function getLandMembers(): Collection
    {
        return $this->landMembers;
    }

    public function addLandMember(LandMember $landMember): static
    {
        if (!$this->landMembers->contains($landMember)) {
            $this->landMembers->add($landMember);
            $landMember->addLandRole($this);
        }

        return $this;
    }

    public function removeLandMember(LandMember $landMember): static
    {
        if ($this->landMembers->removeElement($landMember)) {
            $landMember->removeLandRole($this);
        }

        return $this;
    }

    /**
     * @phpstan-return array<string>|null
     */
    public function getPermissions(): ?array
    {
        return $this->permissions;
    }

    /**
     * @phpstan-param array<string>|null $permissions
     */
    public function setPermissions(?array $permissions): static
    {
        $this->permissions = $permissions;

        return $this;
    }
}
