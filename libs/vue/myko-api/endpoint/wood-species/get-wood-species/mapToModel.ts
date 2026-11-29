import type { ApiWoodSpeciesGetCollectionResponse } from '@lychen/typescript-myko-api-sdk/generated/myko-api';
import type { Collection } from '@lychen/typescript-api-mapping/Collection';
import { optional, required, toCollection } from '@lychen/typescript-api-mapping/mapping';
import type { WoodSpecies } from '@lychen/typescript-front-model-business/mushroom/WoodSpecies';
import type { WithRequired } from '@lychen/typescript-front-model-business/WithRequired';

/** The fields of each member of the page this endpoint always gives. */
export type Member = WithRequired<WoodSpecies, 'id' | 'code'>;

/** The page this endpoint returns, as API Platform gives it, its members as the front's model. */
export function mapToModel(data: ApiWoodSpeciesGetCollectionResponse): Collection<Member> {
  return toCollection(data, mapToMember);
}

function mapToMember(data: ApiWoodSpeciesGetCollectionResponse['member'][number]): Member {
  return {
    id: required(data.uuid, 'wood species uuid'),
    code: required(data.code, 'wood species code'),
    scientificName: optional(data.scientificName),
  };
}
