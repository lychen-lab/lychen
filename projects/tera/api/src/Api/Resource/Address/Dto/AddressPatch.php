<?php

namespace App\Api\Resource\Address\Dto;

use App\Entity\Address;
use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Body of PATCH /api/addresses/{uuid} (merge-patch: absent properties are left as they are).
 */
#[Map(target: Address::class)]
final class AddressPatch
{
    #[Assert\Length(max: 255)]
    public string $streetLine;

    #[Assert\Length(max: 20)]
    public string $postalCode;

    #[Assert\Length(max: 255)]
    public string $city;

    #[Assert\Country]
    public string $countryCode;
}
