import { type ObjectValues } from '@lychen/typescript-utils/transformers/ObjectValues';
import { oneOf } from '@lychen/typescript-utils/transformers/oneOf';
import { AREA_MATCH_ROLE } from './areaMatchRole';
import { AREA_MATCH_STATE, type AreaMatchState } from './areaMatchState';

/** What the rules read of a contact, as the API gives it. */
export interface RuledAreaMatch {
  place?: string | null;
  /** The user's side: a live update, which reaches both parties, does not say. */
  myRole?: string | null;
  /** Unanswered by then, the request expires. */
  respondBy?: string | null;
}

/** The changes of a contact the API offers, one `PATCH` each. */
export const AREA_MATCH_TRANSITION = {
  Accept: 'accept',
  Decline: 'decline',
  Cancel: 'cancel',
  Agree: 'agree',
} as const;

export type AreaMatchTransition = ObjectValues<typeof AREA_MATCH_TRANSITION>;

/** The lengths espace-api accepts, in characters. */
export const AREA_MATCH_INTRODUCTION_LENGTH = { min: 20, max: 1000 } as const;
export const AREA_MATCH_MESSAGE_MAX_LENGTH = 2000;

/** The states in which both parties write to each other. */
const CONVERSATION_STATES: readonly AreaMatchState[] = [
  AREA_MATCH_STATE.Accepted,
  AREA_MATCH_STATE.Agreed,
];

/** The states a contact never leaves. */
const ENDED_STATES: readonly AreaMatchState[] = [
  AREA_MATCH_STATE.Declined,
  AREA_MATCH_STATE.Cancelled,
  AREA_MATCH_STATE.Expired,
  AREA_MATCH_STATE.Agreed,
];

export function isConversationOpen(place?: string | null): boolean {
  const state = oneOf(AREA_MATCH_STATE, place);
  return state !== undefined && CONVERSATION_STATES.includes(state);
}

export function isEnded(place?: string | null): boolean {
  const state = oneOf(AREA_MATCH_STATE, place);
  return state !== undefined && ENDED_STATES.includes(state);
}

/**
 * What the user may do with a contact, as espace-api allows it: the owner accepts or declines a
 * request still in time, the requester withdraws it, and once it is accepted confirms the
 * agreement or withdraws. Nothing for a side the front does not know (a live update).
 */
export function availableTransitions(
  match: RuledAreaMatch,
  now: Date = new Date(),
): AreaMatchTransition[] {
  const { place, myRole, respondBy } = match;
  if (myRole === AREA_MATCH_ROLE.Owner) {
    const inTime = !respondBy || new Date(respondBy) > now;
    return place === AREA_MATCH_STATE.Requested && inTime
      ? [AREA_MATCH_TRANSITION.Accept, AREA_MATCH_TRANSITION.Decline]
      : [];
  }
  if (myRole === AREA_MATCH_ROLE.Requester) {
    if (place === AREA_MATCH_STATE.Requested) {
      return [AREA_MATCH_TRANSITION.Cancel];
    }
    if (place === AREA_MATCH_STATE.Accepted) {
      return [AREA_MATCH_TRANSITION.Agree, AREA_MATCH_TRANSITION.Cancel];
    }
  }
  return [];
}

/**
 * Whether a contact waits on the user: a request they received and have not answered, or
 * messages of the other party they have not read. What the navigation's badge counts.
 */
export function needsAttention(
  match: RuledAreaMatch & { unreadMessages?: number | null },
  now: Date = new Date(),
): boolean {
  if ((match.unreadMessages ?? 0) > 0) {
    return true;
  }
  return (
    match.myRole === AREA_MATCH_ROLE.Owner &&
    availableTransitions(match, now).includes(AREA_MATCH_TRANSITION.Accept)
  );
}
