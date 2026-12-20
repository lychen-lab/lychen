<?php

namespace App\Api\Transform;

use App\Entity\AreaMatch;
use App\Entity\AreaProposal;
use App\Entity\AreaRequest;
use App\Entity\Person;

/**
 * Object mapper transforms of a contact's related entities, given by their source property.
 */
final class AreaMatchFields
{
    public static function uuidOf(AreaProposal|AreaRequest|AreaMatch|null $entity): ?string
    {
        return null === $entity ? null : (string) $entity->getUuid();
    }

    public static function proposalTitle(?AreaProposal $proposal): ?string
    {
        return $proposal?->getTitle();
    }

    public static function proposalCity(?AreaProposal $proposal): ?string
    {
        return $proposal?->getCity();
    }

    public static function ownerGivenName(?AreaProposal $proposal): ?string
    {
        return $proposal?->getProposer()?->getGivenName();
    }

    public static function ownerFamilyName(?AreaProposal $proposal): ?string
    {
        return $proposal?->getProposer()?->getFamilyName();
    }

    public static function givenName(?Person $person): ?string
    {
        return $person?->getGivenName();
    }
}
