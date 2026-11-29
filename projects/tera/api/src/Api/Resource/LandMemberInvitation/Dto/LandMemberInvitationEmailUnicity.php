<?php

namespace App\Api\Resource\LandMemberInvitation\Dto;

/**
 * The answer of GET /api/land_member_invitations/check_email_unicity: whether the land has no
 * invitation for that email yet.
 */
final readonly class LandMemberInvitationEmailUnicity
{
    public function __construct(
        public bool $isUnique,
    ) {
    }
}
