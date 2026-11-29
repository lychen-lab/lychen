import type { ApiStrainsUuidPatchData } from '@lychen/typescript-myko-api-sdk/generated/myko-api';
import type { StrainInput } from '@lychen/typescript-front-model-business/mushroom/Strain';

export interface UpdateStrainVariables {
  id: string;
  /** What the form gives: the whole strain, as it is to become. */
  input: StrainInput;
}

/**
 * The request, from the front's input: a JSON Merge Patch where an optional field the person
 * left blank is `null`, so that the API clears it rather than keeps it.
 */
export function mapToRequest({
  id,
  input,
}: UpdateStrainVariables): Omit<ApiStrainsUuidPatchData, 'url'> {
  return {
    path: { uuid: id },
    body: {
      fungusSpecies: input.fungusSpecies.id,
      name: input.name,
      supplier: input.supplier ?? null,
      notes: input.notes ?? null,
    },
  };
}
