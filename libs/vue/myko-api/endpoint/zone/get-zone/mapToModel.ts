import type { ApiZonesUuidGetResponse } from '@lychen/typescript-myko-api-sdk/generated/myko-api';
import { optional, required, toDate } from '@lychen/typescript-api-mapping/mapping';
import type { Zone } from '@lychen/typescript-front-model-business/mushroom/Zone';
import type { WithRequired } from '@lychen/typescript-front-model-business/WithRequired';

/** The fields of the zone this endpoint always gives. */
export type Model = WithRequired<Zone, 'id' | 'name'>;

/** The zone this endpoint returns as the front's model. */
export function mapToModel(data: ApiZonesUuidGetResponse): Model {
  return {
    id: required(data.uuid, 'zone uuid'),
    name: required(data.name, 'zone name'),
    description: optional(data.description),
    createdAt: toDate(data.createdAt),
    updatedAt: toDate(data.updatedAt),
  };
}
