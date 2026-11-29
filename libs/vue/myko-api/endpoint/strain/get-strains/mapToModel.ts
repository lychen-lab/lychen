import type { ApiStrainsGetCollectionResponse } from '@lychen/typescript-myko-api-sdk/generated/myko-api';
import type { Collection } from '@lychen/typescript-api-mapping/Collection';
import { optional, required, toCollection, toDate } from '@lychen/typescript-api-mapping/mapping';
import type { FungusSpecies } from '@lychen/typescript-front-model-business/mushroom/FungusSpecies';
import type { Strain } from '@lychen/typescript-front-model-business/mushroom/Strain';
import type { WithRequired } from '@lychen/typescript-front-model-business/WithRequired';

/** The fields of each member of the page this endpoint always gives. */
export type Member = WithRequired<Strain, 'id' | 'name'> & {
  fungusSpecies: WithRequired<FungusSpecies, 'id'>;
};

/** The page this endpoint returns, as API Platform gives it, its members as the front's model. */
export function mapToModel(data: ApiStrainsGetCollectionResponse): Collection<Member> {
  return toCollection(data, mapToMember);
}

function mapToMember(data: ApiStrainsGetCollectionResponse['member'][number]): Member {
  return {
    id: required(data.uuid, 'strain uuid'),
    name: required(data.name, 'strain name'),
    supplier: optional(data.supplier),
    notes: optional(data.notes),
    // The API gives the species by uuid: its code and scientific name come from its own list.
    fungusSpecies: { id: required(data.fungusSpecies, 'strain fungus species') },
    createdAt: toDate(data.createdAt),
    updatedAt: toDate(data.updatedAt),
  };
}
