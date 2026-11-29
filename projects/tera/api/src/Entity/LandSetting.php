<?php

namespace App\Entity;

use App\Repository\LandSettingRepository;
use App\Security\Interface\LandAwareInterface;
use Doctrine\ORM\Mapping as ORM;
use Lychen\UtilModel\Abstract\AbstractIdOrmAndUuidApiIdentified;

#[ORM\Entity(repositoryClass: LandSettingRepository::class)]
class LandSetting extends AbstractIdOrmAndUuidApiIdentified implements LandAwareInterface
{
    #[ORM\OneToOne(inversedBy: 'landSetting', cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: false)]
    private Land $land;

    #[ORM\Column]
    private bool $lookingForMember = false;

    public function getLand(): ?Land
    {
        return $this->land ?? null;
    }

    public function setLand(Land $land): static
    {
        $this->land = $land;

        return $this;
    }

    public function isLookingForMember(): ?bool
    {
        return $this->lookingForMember;
    }

    public function setLookingForMember(bool $lookingForMember): static
    {
        $this->lookingForMember = $lookingForMember;

        return $this;
    }
}
