import {
  AREA_REQUEST_STATE,
  type AreaRequest,
} from '@lychen/typescript-front-model-business/area/AreaRequest';

/** The owner archives what is being validated or active (`area_request`'s `archive`). */
export function canArchiveIn(state: AreaRequest['state']): boolean {
  return state === AREA_REQUEST_STATE.PendingValidation || state === AREA_REQUEST_STATE.Active;
}

/**
 * The owner deletes what no one else sees: a draft, or an archived request. What is being
 * validated or active is archived first, as a proposal is, so that moderation and the owners of
 * spaces never lose it unannounced. The API itself lets the owner delete in any place.
 */
export function canDeleteIn(state: AreaRequest['state']): boolean {
  return state === AREA_REQUEST_STATE.Draft || state === AREA_REQUEST_STATE.Archived;
}
