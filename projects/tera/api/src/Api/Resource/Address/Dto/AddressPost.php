<?php

namespace App\Api\Resource\Address\Dto;

use App\Entity\Address;
use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Body of POST /api/addresses.
 */
#[Map(target: Address::class)]
final class AddressPost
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
