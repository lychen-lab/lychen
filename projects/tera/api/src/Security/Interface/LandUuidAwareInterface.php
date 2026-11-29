<?php

namespace App\Security\Interface;

use Symfony\Component\Uid\Uuid;

/**
 * An input DTO creating something in a land, which it names by uuid: the land a voter checks
 * the creation against (PermissionHolderRetriever), as LandAwareInterface gives the land of an
 * entity.
 */
interface LandUuidAwareInterface
{
    /**
     * Not a getter (getLandUuid()), which the serializer would add to the input's schema.
     */
    public function landUuid(): ?Uuid;
}
