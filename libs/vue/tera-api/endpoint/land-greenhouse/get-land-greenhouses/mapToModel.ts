import type { ApiLandGreenhousesGetCollectionResponse } from '@lychen/typescript-tera-api-sdk/generated/tera-api';
import type { Collection } from '@lychen/typescript-api-mapping/Collection';
import { optional, required, toCollection, toDate } from '@lychen/typescript-api-mapping/mapping';
import type { LandGreenhouse } from '@lychen/typescript-front-model-business/land/LandGreenhouse';
import type { WithRequired } from '@lychen/typescript-front-model-business/WithRequired';

/** The fields of each member of the page this endpoint always gives. */
export type Member = WithRequired<LandGreenhouse, 'id' | 'name'>;

/** The page this endpoint returns, as API Platform gives it, its members as the front's model. */
export function mapToModel(data: ApiLandGreenhousesGetCollectionResponse): Collection<Member> {
  return toCollection(data, mapToMember);
}

function mapToMember(data: ApiLandGreenhousesGetCollectionResponse['member'][number]): Member {
  return {
    id: required(data.uuid, 'land greenhouse uuid'),
    name: data.name ?? '',
    constructionDate: toDate(data.constructionDate),
    landId: optional(data.land),
    landAreaIds: data.landAreas ?? [],
    createdAt: toDate(data.createdAt),
    updatedAt: toDate(data.updatedAt),
    // landGreenhouseParameter and landGreenhouseSetting are the uuids of other resources: left
    // out until a screen needs them.
  };
}
