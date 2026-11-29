<?php

namespace App\Entity;

use App\Repository\FungusSpeciesRepository;
use Doctrine\ORM\Mapping as ORM;
use Lychen\UtilModel\Abstract\AbstractIdOrmAndUuidApiIdentified;
use Lychen\UtilModel\Trait\CreatedAtTrait;
use Lychen\UtilModel\Trait\UpdatedAtTrait;

/**
 * Reference data, seeded by DefaultFungusSpeciesStory and read-only through the API.
 * `code` is the slug the app translates; `scientificName` is its fallback.
 */
#[ORM\Entity(repositoryClass: FungusSpeciesRepository::class)]
#[ORM\HasLifecycleCallbacks]
class FungusSpecies extends AbstractIdOrmAndUuidApiIdentified
{
    use CreatedAtTrait;
    use UpdatedAtTrait;

    #[ORM\Column(length: 100, unique: true)]
    private string $code;

    #[ORM\Column(length: 255)]
    private string $scientificName;

    public function getCode(): string
    {
        return $this->code;
    }

    public function setCode(string $code): static
    {
        $this->code = $code;

        return $this;
    }

    public function getScientificName(): string
    {
        return $this->scientificName;
    }

    public function setScientificName(string $scientificName): static
    {
        $this->scientificName = $scientificName;

        return $this;
    }
}
