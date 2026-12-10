import type { ApiInoculationsPostData } from '@lychen/typescript-myko-api-sdk/generated/myko-api';
import { withoutUndefined } from '@lychen/typescript-api-mapping/mapping';
import { toDayInputValue } from '@lychen/typescript-myko/form/dayInput';
import type { InoculationInput } from '@lychen/typescript-front-model-business/mushroom/Inoculation';

export interface CreateInoculationVariables {
  /** The log to inoculate: the form only gives the inoculation. */
  mushroomLogId: string;
  input: InoculationInput;
}

/** The request, from the front's input and its log, under the API's names. */
export function mapToRequest({
  mushroomLogId,
  input,
}: CreateInoculationVariables): Omit<ApiInoculationsPostData, 'url'> {
  return {
    body: withoutUndefined({
      mushroomLog: mushroomLogId,
      strain: input.strain.id,
      inoculatedAt: toDayInputValue(input.inoculatedAt),
      method: input.method,
      quantity: input.quantity,
      notes: input.notes,
    }),
  };
}
