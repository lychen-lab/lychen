<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Lychen\UtilModel\Abstract\AbstractIdOrmAndUuidApiIdentified;
use Lychen\UtilModel\Trait\CreatedAtTrait;
use Lychen\UtilModel\Trait\UpdatedAtTrait;

/**
 * A species of fungus, the one a mycelium belongs to. Reference data, read-only through the API:
 * its rows come from its migration (production) and DefaultFungusSpeciesStory (development and
 * tests).
 * `code` is the slug a client translates; `scientificName` is its fallback.
 */
#[ORM\Entity]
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
