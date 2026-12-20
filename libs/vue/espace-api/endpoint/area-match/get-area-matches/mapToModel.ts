import type { Collection } from '@lychen/typescript-api-mapping/Collection';
import { toCollection } from '@lychen/typescript-api-mapping/mapping';
import type { ApiAreaMatchesGetCollectionResponse } from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import { toAreaMatch, type AreaMatchModel } from '../toAreaMatch';

/** The fields of each contact this endpoint always gives. */
export type Member = AreaMatchModel;

/** A page of the user's contacts, as the front's model. */
export function mapToModel(data: ApiAreaMatchesGetCollectionResponse): Collection<Member> {
  return toCollection(data, toAreaMatch);
}
