import type { ApiLandProposalsGetCollectionResponse } from '@lychen/typescript-tera-api-sdk/generated/tera-api';
import type { Collection } from '@lychen/typescript-api-mapping/Collection';
import {
  oneOf,
  optional,
  required,
  toArray,
  toCollection,
  toDate,
} from '@lychen/typescript-api-mapping/mapping';
import { LAND_INTERACTION_MODE } from '@lychen/typescript-front-model-business/land/LandInteractionMode';
import {
  LAND_PROPOSAL_STATE,
  type LandProposal,
} from '@lychen/typescript-front-model-business/land/LandProposal';
import { LAND_SHARING_CONDITION } from '@lychen/typescript-front-model-business/land/LandSharingCondition';
import type { WithRequired } from '@lychen/typescript-front-model-business/WithRequired';

/** The fields of each member of the page this endpoint always gives. */
export type Member = WithRequired<LandProposal, 'id' | 'title' | 'land' | 'sharingConditions'>;

/** The page this endpoint returns, as API Platform gives it, its members as the front's model. */
export function mapToModel(data: ApiLandProposalsGetCollectionResponse): Collection<Member> {
  return toCollection(data, mapToMember);
}

function mapToMember(data: ApiLandProposalsGetCollectionResponse['member'][number]): Member {
  return {
    id: required(data.uuid, 'land proposal uuid'),
    title: data.title ?? '',
    description: data.description,
    state: oneOf(LAND_PROPOSAL_STATE, data.state),
    // What a reader who is not a member may know of the land.
    land: {
      id: optional(data.land),
      name: optional(data.landName),
      surface: optional(data.landSurface),
      altitude: optional(data.landAltitude),
    },
    city: optional(data.landCity),
    preferredInteractionMode: oneOf(LAND_INTERACTION_MODE, data.preferredInteractionMode),
    sharingConditions: toArray(data.sharingConditions, (condition) =>
      oneOf(LAND_SHARING_CONDITION, condition),
    ).filter((condition) => condition !== undefined),
    expirationDate: toDate(data.expirationDate),
    publishedAt: toDate(data.publishedAt),
    createdAt: toDate(data.createdAt),
    // The garden's description (soilType, orientation, its equipment, gardenState…) and the
    // gardening levels are left out until a screen shows them.
  };
}
