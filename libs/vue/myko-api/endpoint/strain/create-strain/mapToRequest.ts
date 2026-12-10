import type { ApiStrainsPostData } from '@lychen/typescript-myko-api-sdk/generated/myko-api';
import { withoutUndefined } from '@lychen/typescript-api-mapping/mapping';
import type { StrainInput } from '@lychen/typescript-front-model-business/mushroom/Strain';

/** The request, from the front's input, under the API's names. */
export function mapToRequest(input: StrainInput): Omit<ApiStrainsPostData, 'url'> {
  return {
    body: withoutUndefined({
      fungusSpecies: input.fungusSpecies.id,
      name: input.name,
      supplier: input.supplier,
      notes: input.notes,
    }),
  };
}
