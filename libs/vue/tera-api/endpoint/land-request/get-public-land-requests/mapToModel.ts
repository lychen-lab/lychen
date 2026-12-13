import type { ApiLandRequestspublicGetCollectionResponse } from '@lychen/typescript-tera-api-sdk/generated/tera-api';
import type { Collection } from '@lychen/typescript-api-mapping/Collection';
import {
  oneOf,
  required,
  toArray,
  toCollection,
  toDate,
} from '@lychen/typescript-api-mapping/mapping';
import { LAND_INTERACTION_MODE } from '@lychen/typescript-front-model-business/land/LandInteractionMode';
import {
  LAND_REQUEST_STATE,
  type LandRequest,
} from '@lychen/typescript-front-model-business/land/LandRequest';
import { LAND_SHARING_CONDITION } from '@lychen/typescript-front-model-business/land/LandSharingCondition';
import type { WithRequired } from '@lychen/typescript-front-model-business/WithRequired';

/** The fields of each member of the page this endpoint always gives. */
export type Member = WithRequired<LandRequest, 'id' | 'title' | 'sharingConditions'>;

/** The page this endpoint returns, as API Platform gives it, its members as the front's model. */
export function mapToModel(data: ApiLandRequestspublicGetCollectionResponse): Collection<Member> {
  return toCollection(data, mapToMember);
}

function mapToMember(data: ApiLandRequestspublicGetCollectionResponse['member'][number]): Member {
  return {
    id: required(data.uuid, 'land request uuid'),
    title: data.title ?? '',
    message: data.message,
    state: oneOf(LAND_REQUEST_STATE, data.state),
    preferredInteractionMode: oneOf(LAND_INTERACTION_MODE, data.preferredInteractionMode),
    sharingConditions: toArray(data.sharingConditions, (condition) =>
      oneOf(LAND_SHARING_CONDITION, condition),
    ).filter((condition) => condition !== undefined),
    expirationDate: toDate(data.expirationDate),
    publishedAt: toDate(data.publishedAt),
    createdAt: toDate(data.createdAt),
    // What the person looks for (minimumSurfaceWanted, gardeningLevel, hasTools,
    // supportsLocalFoodSecurity) is left out until a screen shows it.
  };
}
