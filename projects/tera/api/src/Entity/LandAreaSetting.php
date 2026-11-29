<?php

namespace App\Entity;

use App\Repository\LandAreaSettingRepository;
use App\Security\Interface\LandAwareInterface;
use Doctrine\ORM\Mapping as ORM;
use Lychen\UtilModel\Abstract\AbstractIdOrmAndUuidApiIdentified;

#[ORM\Entity(repositoryClass: LandAreaSettingRepository::class)]
class LandAreaSetting extends AbstractIdOrmAndUuidApiIdentified implements LandAwareInterface
{
    #[ORM\OneToOne(inversedBy: 'landAreaSetting', cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: false)]
    private LandArea $landArea;

    #[ORM\Column]
    private bool $rotationActivated = false;

    public function isRotationActivated(): ?bool
    {
        return $this->rotationActivated;
    }

    public function setRotationActivated(bool $rotationActivated): static
    {
        $this->rotationActivated = $rotationActivated;

        return $this;
    }

    public function getLand(): ?Land
    {
        return $this->getLandArea()->getLand();
    }

    public function getLandArea(): ?LandArea
    {
        return $this->landArea ?? null;
    }

    public function setLandArea(LandArea $landArea): static
    {
        $this->landArea = $landArea;

        return $this;
    }
}
