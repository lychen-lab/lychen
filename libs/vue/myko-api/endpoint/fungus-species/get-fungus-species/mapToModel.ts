import type { ApiFungusSpeciesGetCollectionResponse } from '@lychen/typescript-myko-api-sdk/generated/myko-api';
import type { Collection } from '@lychen/typescript-api-mapping/Collection';
import { optional, required, toCollection } from '@lychen/typescript-api-mapping/mapping';
import type { FungusSpecies } from '@lychen/typescript-front-model-business/mushroom/FungusSpecies';
import type { WithRequired } from '@lychen/typescript-front-model-business/WithRequired';

/** The fields of each member of the page this endpoint always gives. */
export type Member = WithRequired<FungusSpecies, 'id' | 'code'>;

/** The page this endpoint returns, as API Platform gives it, its members as the front's model. */
export function mapToModel(data: ApiFungusSpeciesGetCollectionResponse): Collection<Member> {
  return toCollection(data, mapToMember);
}

function mapToMember(data: ApiFungusSpeciesGetCollectionResponse['member'][number]): Member {
  return {
    id: required(data.uuid, 'fungus species uuid'),
    code: required(data.code, 'fungus species code'),
    scientificName: optional(data.scientificName),
  };
}
