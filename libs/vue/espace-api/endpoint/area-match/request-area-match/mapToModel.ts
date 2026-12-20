import type { ApiAreaMatchesPostResponse } from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import { toAreaMatch, type AreaMatchModel } from '../toAreaMatch';

/** The fields of the new contact this endpoint always gives. */
export type Model = AreaMatchModel;

/** The new contact, `requested`, as the front's model. */
export function mapToModel(data: ApiAreaMatchesPostResponse): Model {
  return toAreaMatch(data);
}
