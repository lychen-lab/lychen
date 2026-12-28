<?php

namespace App\Workflow\AreaMatch;

/**
 * The lifecycle of a contact between a person looking for a space and a published proposal's
 * owner: the MatchLifecycleWorkflow of docs/espace/architecture.md, kept in the database
 * (AreaMatch::$place) until Temporal orchestrates it (B5), whose activities will then apply these
 * same transitions through AreaMatchLifecycle.
 *
 * The requester asks (requested), the owner accepts or declines; past its deadline an
 * unanswered request expires. Once accepted, both may write; the requester then confirms the
 * agreement (agreed), which closes their request, or either cancels.
 */
final class AreaMatchWorkflow
{
    public const string NAME = 'area_match_lifecycle';

    public const string PLACE_REQUESTED = 'requested';
    public const string PLACE_ACCEPTED = 'accepted';
    public const string PLACE_DECLINED = 'declined';
    public const string PLACE_CANCELLED = 'cancelled';
    public const string PLACE_EXPIRED = 'expired';
    public const string PLACE_AGREED = 'agreed';

    public const array PLACES = [
        self::PLACE_REQUESTED,
        self::PLACE_ACCEPTED,
        self::PLACE_DECLINED,
        self::PLACE_CANCELLED,
        self::PLACE_EXPIRED,
        self::PLACE_AGREED,
    ];

    /** The places of a contact still going on: one at most per proposal and requester. */
    public const array ACTIVE_PLACES = [self::PLACE_REQUESTED, self::PLACE_ACCEPTED];

    /** The places where both parties may write to each other. */
    public const array CONVERSATION_PLACES = [self::PLACE_ACCEPTED, self::PLACE_AGREED];

    public const string TRANSITION_ACCEPT = 'accept';
    public const string TRANSITION_DECLINE = 'decline';
    public const string TRANSITION_CANCEL = 'cancel';
    public const string TRANSITION_AGREE = 'agree';
    public const string TRANSITION_EXPIRE = 'expire';

    /** The owner of the proposal answers. */
    public const array OWNER_TRANSITIONS = [self::TRANSITION_ACCEPT, self::TRANSITION_DECLINE];

    /** The requester withdraws, or confirms the agreement. */
    public const array REQUESTER_TRANSITIONS = [self::TRANSITION_CANCEL, self::TRANSITION_AGREE];

    /** Nobody applies it through the API: MatchLifecycleWorkflow at the deadline, app:area-matches:expire as a backstop. */
    public const array SYSTEM_TRANSITIONS = [self::TRANSITION_EXPIRE];
}
