<?php

namespace App\Entity;

use App\Repository\LandMemberSettingRepository;
use Doctrine\ORM\Mapping as ORM;
use Lychen\UtilModel\Abstract\AbstractIdOrmAndUuidApiIdentified;

#[ORM\Entity(repositoryClass: LandMemberSettingRepository::class)]
class LandMemberSetting extends AbstractIdOrmAndUuidApiIdentified
{
    #[ORM\OneToOne(inversedBy: 'landMemberSetting', cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: false)]
    private LandMember $landMember;

    #[ORM\Column]
    private bool $emailNotificationActivated = false;

    public function isEmailNotificationActivated(): ?bool
    {
        return $this->emailNotificationActivated;
    }

    public function setEmailNotificationActivated(bool $emailNotificationActivated): static
    {
        $this->emailNotificationActivated = $emailNotificationActivated;

        return $this;
    }

    public function getLandMember(): ?LandMember
    {
        return $this->landMember ?? null;
    }

    public function setLandMember(LandMember $landMember): static
    {
        $this->landMember = $landMember;

        return $this;
    }
}
