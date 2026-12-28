import { describe, expect, it } from 'vitest';
import { UnsupportedPhotoTypeError } from '@lychen/vue-business-espace-api/composables/use-upload-area-proposal-photo/useUploadAreaProposalPhoto';
import {
  actionErrorKey,
  canArchiveIn,
  canDeleteIn,
  deletionErrorKey,
  photoErrorKey,
} from './ownerActions';

describe('owner actions', () => {
  it.each([
    ['draft', false, true],
    ['verification', true, false],
    ['published', true, false],
    ['archived', false, true],
    [undefined, false, false],
  ] as const)('in %s: archive %s, delete %s', (state, archive, remove) => {
    expect(canArchiveIn(state)).toBe(archive);
    expect(canDeleteIn(state)).toBe(remove);
  });
});

describe('actionErrorKey', () => {
  it.each([
    [409, 'conflict'],
    [404, 'not_yours'],
    [500, 'error'],
    [undefined, 'error'],
  ] as const)('words a %s as %s', (status, key) => {
    expect(actionErrorKey(status)).toBe(key);
  });
});

describe('photoErrorKey', () => {
  function apiError(status: number) {
    return new Error(`/api/area_proposal_photos: ${status}`, { cause: { status } });
  }

  it.each([
    [apiError(409), 'photo_conflict'],
    [apiError(422), 'photo_refused'],
    [new UnsupportedPhotoTypeError('image/gif'), 'photo_refused'],
    [apiError(500), 'photo_error'],
    [
      new Error("The photo's upload failed: 403 Forbidden", { cause: { status: 403 } }),
      'photo_error',
    ],
    [new TypeError('Failed to fetch'), 'photo_error'],
  ] as const)('words %s as %s', (error, key) => {
    expect(photoErrorKey(error)).toBe(key);
  });
});

describe('deletionErrorKey', () => {
  it.each([
    [409, 'has_contacts'],
    [404, 'not_yours'],
    [undefined, 'error'],
  ] as const)('words a %s as %s', (status, key) => {
    expect(deletionErrorKey(status)).toBe(key);
  });
});
