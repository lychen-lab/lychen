<?php

namespace App\Entity;

/**
 * A listing located by its postal code and city, from which the API geocodes its coordinates
 * (GeolocateProcessor). The coordinates are kept precise, never exposed as such: the API only
 * gives them, and computes distances from them, rounded (PublicLocation).
 */
interface GeolocatedInterface
{
    public function getPostalCode(): ?string;

    public function getCity(): ?string;

    public function getLatitude(): ?float;

    public function getLongitude(): ?float;

    public function setCoordinates(?float $latitude, ?float $longitude): static;
}
