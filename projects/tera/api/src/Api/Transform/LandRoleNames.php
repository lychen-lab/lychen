<?php

namespace App\Api\Transform;

use App\Entity\LandRole;

/**
 * Object mapper transform exposing the names of the roles of a member or an invitation, next to
 * their uuids: what a screen shows, even to an invitee, who cannot read the land's roles.
 */
final class LandRoleNames
{
    /**
     * @param iterable<LandRole> $landRoles
     *
     * @return list<string>
     */
    public static function of(iterable $landRoles): array
    {
        $names = [];
        foreach ($landRoles as $landRole) {
            $names[] = (string) $landRole->getName();
        }

        return $names;
    }
}
