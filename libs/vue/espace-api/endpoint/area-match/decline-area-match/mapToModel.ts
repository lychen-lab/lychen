import type { ApiAreaMatchesUuiddeclinePatchResponse } from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import { toAreaMatch, type AreaMatchModel } from '../toAreaMatch';

/** The fields of the contact this endpoint always gives. */
export type Model = AreaMatchModel;

/** The contact, in its new state, as the front's model. */
export function mapToModel(data: ApiAreaMatchesUuiddeclinePatchResponse): Model {
  return toAreaMatch(data);
}
