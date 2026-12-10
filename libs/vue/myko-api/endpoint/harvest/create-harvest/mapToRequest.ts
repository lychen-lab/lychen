import type { ApiHarvestsPostData } from '@lychen/typescript-myko-api-sdk/generated/myko-api';
import { withoutUndefined } from '@lychen/typescript-api-mapping/mapping';
import { toDayInputValue } from '@lychen/typescript-myko/form/dayInput';
import type { HarvestInput } from '@lychen/typescript-front-model-business/mushroom/Harvest';

export interface CreateHarvestVariables {
  /** The log that is weighed: the form only gives the harvest. */
  mushroomLogId: string;
  input: HarvestInput;
}

/** The request, from the front's input and its log, under the API's names. */
export function mapToRequest({
  mushroomLogId,
  input,
}: CreateHarvestVariables): Omit<ApiHarvestsPostData, 'url'> {
  return {
    body: withoutUndefined({
      mushroomLog: mushroomLogId,
      harvestedAt: toDayInputValue(input.harvestedAt),
      weightGrams: input.weightGrams,
      notes: input.notes,
    }),
  };
}
