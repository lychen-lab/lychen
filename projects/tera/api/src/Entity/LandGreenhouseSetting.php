<?php

namespace App\Entity;

use App\Repository\LandGreenhouseSettingRepository;
use App\Security\Interface\LandAwareInterface;
use Doctrine\ORM\Mapping as ORM;
use Lychen\UtilModel\Abstract\AbstractIdOrmAndUuidApiIdentified;

#[ORM\Entity(repositoryClass: LandGreenhouseSettingRepository::class)]
class LandGreenhouseSetting extends AbstractIdOrmAndUuidApiIdentified implements LandAwareInterface
{
    #[ORM\OneToOne(inversedBy: 'landGreenhouseSetting', cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: false)]
    private LandGreenhouse $landGreenhouse;

    public function getLand(): ?Land
    {
        return $this->getLandGreenhouse()->getLand();
    }

    public function getLandGreenhouse(): ?LandGreenhouse
    {
        return $this->landGreenhouse ?? null;
    }

    public function setLandGreenhouse(LandGreenhouse $landGreenhouse): static
    {
        $this->landGreenhouse = $landGreenhouse;

        return $this;
    }
}
