import type { ApiAreaMatchesUuidreadPatchResponse } from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import { toAreaMatch, type AreaMatchModel } from '../toAreaMatch';

/** The fields of the contact this endpoint always gives. */
export type Model = AreaMatchModel;

/** The contact, its messages read, as the front's model. */
export function mapToModel(data: ApiAreaMatchesUuidreadPatchResponse): Model {
  return toAreaMatch(data);
}
