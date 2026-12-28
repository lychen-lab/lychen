import type { ApiStrainsUuidPatchData } from '@lychen/typescript-myko-api-sdk/generated/myko-api';

export interface UpdateStrainVariables {
  uuid: string;
  /** What the form gives: the whole strain, as it is to become. */
  input: {
    /** The uuid of the species. */
    fungusSpecies: string;
    name: string;
    supplier?: string;
    notes?: string;
  };
}

/**
 * The request: a JSON Merge Patch of the whole form. A field the person cleared is sent as `null`:
 * left out, it would keep its old value.
 */
export function mapToRequest({
  uuid,
  input,
}: UpdateStrainVariables): Omit<ApiStrainsUuidPatchData, 'url'> {
  return {
    path: { uuid },
    body: {
      fungusSpecies: input.fungusSpecies,
      name: input.name,
      supplier: input.supplier ?? null,
      notes: input.notes ?? null,
    },
  };
}
