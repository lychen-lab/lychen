import type { ApiLandsUuidGetResponse } from '@lychen/typescript-tera-api-sdk/generated/tera-api';
import { optional, required, toDate } from '@lychen/typescript-api-mapping/mapping';
import type { Land } from '@lychen/typescript-front-model-business/land/Land';
import type { WithRequired } from '@lychen/typescript-front-model-business/WithRequired';

/** The fields of the land this endpoint always gives. */
export type Model = WithRequired<Land, 'id' | 'name'>;

/** The land this endpoint returns, as the front's model. */
export function mapToModel(data: ApiLandsUuidGetResponse): Model {
  return {
    id: required(data.uuid, 'land uuid'),
    name: data.name ?? '',
    surface: optional(data.surface),
    altitude: optional(data.altitude),
    createdAt: toDate(data.createdAt),
    updatedAt: toDate(data.updatedAt),
    // landMembers, landAreas and landSetting are the uuids of other resources: left out until
    // a screen needs them.
  };
}
