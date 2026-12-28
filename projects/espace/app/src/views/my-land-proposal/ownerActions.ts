import { readApiStatus } from '@lychen/typescript-api-client/readApiStatus';
import { UnsupportedPhotoTypeError } from '@lychen/vue-business-espace-api/composables/use-upload-area-proposal-photo/useUploadAreaProposalPhoto';
import { AREA_PROPOSAL_STATE } from '@lychen/vue-business-espace-core/area-proposal/immutable/areaProposalState';

/** The owner archives what is being checked or published (`area_proposal_publishing`). */
export function canArchiveIn(state: string | null | undefined): boolean {
  return state === AREA_PROPOSAL_STATE.Verification || state === AREA_PROPOSAL_STATE.Published;
}

/**
 * The owner deletes what no one else sees: a draft, or an archived proposal. What is being checked
 * or published is archived first, so that moderation and visitors never lose it unannounced.
 */
export function canDeleteIn(state: string | null | undefined): boolean {
  return state === AREA_PROPOSAL_STATE.Draft || state === AREA_PROPOSAL_STATE.Archived;
}

/**
 * The message of a failed owner action, by the status the API answered with:
 * - 409: the listing moved meanwhile (submitted, published, sent back…). The composable's upkeep
 *   has already refetched it, and the actions on screen follow its new state.
 * - 404: the listing is not the user's. The API exposes no owner, so this page cannot tell before
 *   it asks: an owner action on someone else's listing (a published one, say, reached by its URL)
 *   is a 404, never a 403.
 * - anything else: a failure worth trying again.
 */
export function actionErrorKey(status: number | undefined): 'conflict' | 'not_yours' | 'error' {
  if (status === 409) {
    return 'conflict';
  }
  return status === 404 ? 'not_yours' : 'error';
}

/**
 * The message of a failed change of the photos:
 * - 409: the proposal is no longer a draft, or the file had not reached the storage yet.
 * - 422, or a type no photo may be: the file was refused (type, size, the tenth photo reached).
 * - anything else, the storage's own failures included: a failure worth trying again.
 */
export function photoErrorKey(error: unknown): 'photo_conflict' | 'photo_refused' | 'photo_error' {
  const status = readApiStatus(error);
  if (status === 409) {
    return 'photo_conflict';
  }
  return status === 422 || error instanceof UnsupportedPhotoTypeError
    ? 'photo_refused'
    : 'photo_error';
}

/**
 * The message of a failed deletion: a 409 is a proposal people were in contact about, whose
 * messages belong to them too. It stays archived.
 */
export function deletionErrorKey(
  status: number | undefined,
): 'has_contacts' | ReturnType<typeof actionErrorKey> {
  return status === 409 ? 'has_contacts' : actionErrorKey(status);
}
