import type { ApiInoculationsUuidPatchData } from '@lychen/typescript-myko-api-sdk/generated/myko-api';
import { toDayInputValue } from '@lychen/typescript-myko/form/dayInput';
import type { InoculationInput } from '@lychen/typescript-front-model-business/mushroom/Inoculation';

export interface UpdateInoculationVariables {
  id: string;
  /** What the form gives: the whole inoculation, as it is to become. It stays on its log. */
  input: InoculationInput;
}

/**
 * The request, from the front's input: a JSON Merge Patch where an optional field the person
 * left blank is `null`, so that the API clears it rather than keeps it.
 */
export function mapToRequest({
  id,
  input,
}: UpdateInoculationVariables): Omit<ApiInoculationsUuidPatchData, 'url'> {
  return {
    path: { uuid: id },
    body: {
      strain: input.strain.id,
      inoculatedAt: toDayInputValue(input.inoculatedAt),
      method: input.method,
      quantity: input.quantity ?? null,
      notes: input.notes ?? null,
    },
  };
}
