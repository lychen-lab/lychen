import {
  AREA_MATCH_ROLE,
  AREA_MATCH_STATE,
} from '@lychen/typescript-front-model-business/area/AreaMatch';
import { describe, expect, it } from 'vitest';
import {
  availableTransitions,
  isConversationOpen,
  isEnded,
  needsAttention,
} from './areaMatchRules';

const NOW = new Date('2026-12-20T12:00:00Z');
const LATER = new Date('2026-12-30T12:00:00Z');
const EARLIER = new Date('2026-12-19T12:00:00Z');

describe('a contact', () => {
  it('lets the owner answer a request in time, and nothing else', () => {
    const owner = { myRole: AREA_MATCH_ROLE.Owner, respondBy: LATER };

    expect(availableTransitions({ ...owner, state: AREA_MATCH_STATE.Requested }, NOW)).toEqual([
      'accept',
      'decline',
    ]);
    expect(
      availableTransitions(
        { ...owner, state: AREA_MATCH_STATE.Requested, respondBy: EARLIER },
        NOW,
      ),
    ).toEqual([]);
    expect(availableTransitions({ ...owner, state: AREA_MATCH_STATE.Accepted }, NOW)).toEqual([]);
  });

  it('lets the requester withdraw, and agree once accepted', () => {
    const requester = { myRole: AREA_MATCH_ROLE.Requester };

    expect(availableTransitions({ ...requester, state: AREA_MATCH_STATE.Requested })).toEqual([
      'cancel',
    ]);
    expect(availableTransitions({ ...requester, state: AREA_MATCH_STATE.Accepted })).toEqual([
      'agree',
      'cancel',
    ]);
    for (const state of ['declined', 'cancelled', 'expired', 'agreed'] as const) {
      expect(availableTransitions({ ...requester, state })).toEqual([]);
    }
  });

  it('offers nothing to a side it does not know', () => {
    expect(availableTransitions({ state: AREA_MATCH_STATE.Requested })).toEqual([]);
  });

  it('has a conversation once accepted, which the agreement keeps open', () => {
    expect(isConversationOpen(AREA_MATCH_STATE.Requested)).toBe(false);
    expect(isConversationOpen(AREA_MATCH_STATE.Accepted)).toBe(true);
    expect(isConversationOpen(AREA_MATCH_STATE.Agreed)).toBe(true);
    expect(isConversationOpen(AREA_MATCH_STATE.Declined)).toBe(false);
    expect(isEnded(AREA_MATCH_STATE.Agreed)).toBe(true);
    expect(isEnded(AREA_MATCH_STATE.Accepted)).toBe(false);
    expect(isEnded(undefined)).toBe(false);
  });

  it('needs the attention of an owner who has to answer, or of anyone with unread messages', () => {
    expect(
      needsAttention(
        { myRole: AREA_MATCH_ROLE.Owner, state: AREA_MATCH_STATE.Requested, respondBy: LATER },
        NOW,
      ),
    ).toBe(true);
    expect(
      needsAttention({ myRole: AREA_MATCH_ROLE.Requester, state: AREA_MATCH_STATE.Requested }, NOW),
    ).toBe(false);
    expect(
      needsAttention(
        { myRole: AREA_MATCH_ROLE.Requester, state: AREA_MATCH_STATE.Accepted, unreadMessages: 2 },
        NOW,
      ),
    ).toBe(true);
  });
});
