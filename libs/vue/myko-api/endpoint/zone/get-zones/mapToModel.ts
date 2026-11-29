import type { ApiZonesGetCollectionResponse } from '@lychen/typescript-myko-api-sdk/generated/myko-api';
import type { Collection } from '@lychen/typescript-api-mapping/Collection';
import { optional, required, toCollection, toDate } from '@lychen/typescript-api-mapping/mapping';
import type { Zone } from '@lychen/typescript-front-model-business/mushroom/Zone';
import type { WithRequired } from '@lychen/typescript-front-model-business/WithRequired';

/** The fields of each member of the page this endpoint always gives. */
export type Member = WithRequired<Zone, 'id' | 'name'>;

/** The page this endpoint returns, as API Platform gives it, its members as the front's model. */
export function mapToModel(data: ApiZonesGetCollectionResponse): Collection<Member> {
  return toCollection(data, mapToMember);
}

function mapToMember(data: ApiZonesGetCollectionResponse['member'][number]): Member {
  return {
    id: required(data.uuid, 'zone uuid'),
    name: required(data.name, 'zone name'),
    description: optional(data.description),
    createdAt: toDate(data.createdAt),
    updatedAt: toDate(data.updatedAt),
  };
}
