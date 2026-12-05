<?php

namespace App\Security\Service;

use App\Entity\Person;
use Gedmo\Tool\ActorProviderInterface;

/**
 * Who Blameable blames: the person the user acts for, as a blameable field is a relation to
 * Person, which an API key cannot be. Asked at each change, so that a FrankenPHP worker never
 * blames the user of a previous request.
 */
final readonly class BlameableActorProvider implements ActorProviderInterface
{
    public function __construct(private ActingPersonResolver $actingPersonResolver)
    {
    }

    public function getActor(): ?Person
    {
        return $this->actingPersonResolver->resolve();
    }
}
