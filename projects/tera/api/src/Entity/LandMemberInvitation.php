<?php

namespace App\Entity;

use App\Repository\LandMemberInvitationRepository;
use App\Security\Interface\LandAwareInterface;
use App\Validator\LandRolesBelongToLand;
use App\Workflow\LandMemberInvitation\LandMemberInvitationWorkflowPlace;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Lychen\UtilModel\Abstract\AbstractIdOrmAndUuidApiIdentified;
use Lychen\UtilModel\Trait\CreatedAtTrait;

#[ORM\Entity(repositoryClass: LandMemberInvitationRepository::class)]
#[ORM\HasLifecycleCallbacks]
#[ORM\UniqueConstraint(name: 'land_member_invitation_unique_email_land', columns: ['email', 'land_id'])]
#[LandRolesBelongToLand]
class LandMemberInvitation extends AbstractIdOrmAndUuidApiIdentified implements LandAwareInterface
{
    use CreatedAtTrait;

    #[ORM\ManyToOne(inversedBy: 'landMemberInvitations')]
    #[ORM\JoinColumn(nullable: false)]
    private Land $land;

    #[ORM\Column(length: 255)]
    private string $email;

    /**
     * @var Collection<int, LandRole>
     */
    #[ORM\ManyToMany(targetEntity: LandRole::class)]
    private Collection $landRoles;

    #[ORM\Column(length: 255)]
    private string $state = LandMemberInvitationWorkflowPlace::PENDING;

    #[ORM\ManyToOne(inversedBy: 'landMemberInvitations')]
    private ?Person $person = null;

    #[ORM\Column(type: Types::DATETIME_UTC_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $acceptedAt = null;

    #[ORM\Column(type: Types::DATETIME_UTC_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $refusedAt = null;

    public function __construct()
    {
        parent::__construct();
        $this->landRoles = new ArrayCollection();
    }

    public function getLand(): ?Land
    {
        return $this->land ?? null;
    }

    public function setLand(?Land $land): static
    {
        // Null (from Land::removeLandMemberInvitation()) leaves it unset, as Doctrine does for a NOT NULL column.
        if (null === $land) {
            unset($this->land);
        } else {
            $this->land = $land;
        }

        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email ?? null;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;

        return $this;
    }

    /**
     * @return Collection<int, LandRole>
     */
    public function getLandRoles(): Collection
    {
        return $this->landRoles;
    }

    public function addLandRole(LandRole $landRole): static
    {
        if (!$this->landRoles->contains($landRole)) {
            $this->landRoles->add($landRole);
        }

        return $this;
    }

    public function removeLandRole(LandRole $landRole): static
    {
        $this->landRoles->removeElement($landRole);

        return $this;
    }

    public function getState(): ?string
    {
        return $this->state;
    }

    public function setState(string $state): static
    {
        $this->state = $state;

        return $this;
    }

    public function getPerson(): ?Person
    {
        return $this->person;
    }

    public function setPerson(?Person $person): static
    {
        $this->person = $person;

        return $this;
    }

    public function getAcceptedAt(): ?\DateTimeImmutable
    {
        return $this->acceptedAt;
    }

    public function setAcceptedAt(?\DateTimeImmutable $acceptedAt): static
    {
        $this->acceptedAt = $acceptedAt;

        return $this;
    }

    public function getRefusedAt(): ?\DateTimeImmutable
    {
        return $this->refusedAt;
    }

    public function setRefusedAt(?\DateTimeImmutable $refusedAt): static
    {
        $this->refusedAt = $refusedAt;

        return $this;
    }
}
