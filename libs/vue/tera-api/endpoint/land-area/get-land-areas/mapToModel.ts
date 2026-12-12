import type { ApiLandAreasGetCollectionResponse } from '@lychen/typescript-tera-api-sdk/generated/tera-api';
import type { Collection } from '@lychen/typescript-api-mapping/Collection';
import {
  oneOf,
  optional,
  required,
  toCollection,
  toDate,
} from '@lychen/typescript-api-mapping/mapping';
import {
  LAND_AREA_KIND,
  LAND_AREA_STATE,
  type LandArea,
} from '@lychen/typescript-front-model-business/land/LandArea';
import type { WithRequired } from '@lychen/typescript-front-model-business/WithRequired';

/** The fields of each member of the page this endpoint always gives. */
export type Member = WithRequired<LandArea, 'id' | 'name'>;

/** The page this endpoint returns, as API Platform gives it, its members as the front's model. */
export function mapToModel(data: ApiLandAreasGetCollectionResponse): Collection<Member> {
  return toCollection(data, mapToMember);
}

function mapToMember(data: ApiLandAreasGetCollectionResponse['member'][number]): Member {
  return {
    id: required(data.uuid, 'land area uuid'),
    name: data.name ?? '',
    description: optional(data.description),
    kind: oneOf(LAND_AREA_KIND, data.kind),
    state: oneOf(LAND_AREA_STATE, data.state),
    landId: optional(data.land),
    landGreenhouseId: optional(data.landGreenhouse),
    createdAt: toDate(data.createdAt),
    updatedAt: toDate(data.updatedAt),
    // landAreaSetting, landAreaParameter, landTasks and landCultivationPlans are the uuids of
    // other resources: left out until a screen needs them.
  };
}
