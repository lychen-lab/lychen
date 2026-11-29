import type { ApiStrainsUuidPatchResponse } from '@lychen/typescript-myko-api-sdk/generated/myko-api';
import { optional, required, toDate } from '@lychen/typescript-api-mapping/mapping';
import type { FungusSpecies } from '@lychen/typescript-front-model-business/mushroom/FungusSpecies';
import type { Strain } from '@lychen/typescript-front-model-business/mushroom/Strain';
import type { WithRequired } from '@lychen/typescript-front-model-business/WithRequired';

/** The fields of the strain this endpoint always gives. */
export type Model = WithRequired<Strain, 'id' | 'name'> & {
  fungusSpecies: WithRequired<FungusSpecies, 'id'>;
};

/** The changed strain as the front's model. */
export function mapToModel(data: ApiStrainsUuidPatchResponse): Model {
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
