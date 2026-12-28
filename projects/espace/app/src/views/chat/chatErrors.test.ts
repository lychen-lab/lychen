import { describe, expect, it } from 'vitest';
import { actionErrorKey, sendErrorKey } from './chatErrors';

function failure(status: number) {
  return new Error(`/api/area_matches/x: ${status}`, { cause: { status } });
}

describe('the errors of a conversation', () => {
  it('tell a contact that moved, a change that is not the user’s, and a failure apart', () => {
    expect(actionErrorKey(failure(409))).toBe('conflict');
    expect(actionErrorKey(failure(404))).toBe('not_allowed');
    expect(actionErrorKey(failure(500))).toBe('error');
    expect(actionErrorKey(new Error('offline'))).toBe('error');
  });

  it('tell a closed conversation from a failure', () => {
    expect(sendErrorKey(failure(409))).toBe('send_closed');
    expect(sendErrorKey(failure(500))).toBe('send_error');
  });
});
