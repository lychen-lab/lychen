<?php

namespace App\Entity;

use App\Repository\LandGreenhouseRepository;
use App\Security\Interface\LandAwareInterface;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Lychen\UtilModel\Abstract\AbstractIdOrmAndUuidApiIdentified;
use Lychen\UtilModel\Trait\CreatedAtTrait;
use Lychen\UtilModel\Trait\UpdatedAtTrait;

#[ORM\Entity(repositoryClass: LandGreenhouseRepository::class)]
#[ORM\HasLifecycleCallbacks]
class LandGreenhouse extends AbstractIdOrmAndUuidApiIdentified implements LandAwareInterface
{
    use CreatedAtTrait;
    use UpdatedAtTrait;

    #[ORM\Column(length: 255)]
    private string $name;

    #[ORM\Column(type: Types::DATETIME_UTC_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $constructionDate = null;

    /**
     * @var Collection<int, LandArea>
     */
    #[ORM\OneToMany(targetEntity: LandArea::class, mappedBy: 'landGreenhouse')]
    private Collection $landAreas;

    #[ORM\ManyToOne(inversedBy: 'landGreenhouses')]
    #[ORM\JoinColumn(nullable: false)]
    private Land $land;

    #[ORM\OneToOne(mappedBy: 'landGreenhouse', cascade: ['persist', 'remove'])]
    private ?LandGreenhouseParameter $landGreenhouseParameter = null;

    #[ORM\OneToOne(mappedBy: 'landGreenhouse', cascade: ['persist', 'remove'])]
    private ?LandGreenhouseSetting $landGreenhouseSetting = null;

    public function __construct()
    {
        parent::__construct();
        $this->landAreas = new ArrayCollection();
        $this->setLandGreenhouseSetting(new LandGreenhouseSetting());
        $this->setLandGreenhouseParameter(new LandGreenhouseParameter());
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

    public function getConstructionDate(): ?\DateTimeInterface
    {
        return $this->constructionDate;
    }

    public function setConstructionDate(?\DateTimeInterface $constructionDate): static
    {
        $this->constructionDate = $constructionDate;

        return $this;
    }

    /**
     * @return Collection<int, LandArea>
     */
    public function getLandAreas(): Collection
    {
        return $this->landAreas;
    }

    public function addLandArea(LandArea $landArea): static
    {
        if (!$this->landAreas->contains($landArea)) {
            $this->landAreas->add($landArea);
            $landArea->setLandGreenhouse($this);
        }

        return $this;
    }

    public function removeLandArea(LandArea $landArea): static
    {
        if ($this->landAreas->removeElement($landArea)) {
            // set the owning side to null (unless already changed)
            if ($landArea->getLandGreenhouse() === $this) {
                $landArea->setLandGreenhouse(null);
            }
        }

        return $this;
    }

    public function getLand(): ?Land
    {
        return $this->land ?? null;
    }

    public function setLand(?Land $land): static
    {
        // Null (from Land::removeLandGreenhouse()) leaves it unset, as Doctrine does for a NOT NULL column.
        if (null === $land) {
            unset($this->land);
        } else {
            $this->land = $land;
        }

        return $this;
    }

    public function getLandGreenhouseParameter(): ?LandGreenhouseParameter
    {
        return $this->landGreenhouseParameter;
    }

    public function setLandGreenhouseParameter(LandGreenhouseParameter $landGreenhouseParameter): static
    {
        // set the owning side of the relation if necessary
        if ($landGreenhouseParameter->getLandGreenhouse() !== $this) {
            $landGreenhouseParameter->setLandGreenhouse($this);
        }

        $this->landGreenhouseParameter = $landGreenhouseParameter;

        return $this;
    }

    public function getLandGreenhouseSetting(): ?LandGreenhouseSetting
    {
        return $this->landGreenhouseSetting;
    }

    public function setLandGreenhouseSetting(LandGreenhouseSetting $landGreenhouseSetting): static
    {
        // set the owning side of the relation if necessary
        if ($landGreenhouseSetting->getLandGreenhouse() !== $this) {
            $landGreenhouseSetting->setLandGreenhouse($this);
        }

        $this->landGreenhouseSetting = $landGreenhouseSetting;

        return $this;
    }
}
