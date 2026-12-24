import type { ApiHarvestsPostData } from '@lychen/typescript-myko-api-sdk/generated/myko-api';
import { toDayInputValue } from '@lychen/typescript-myko/form/dayInput';

export interface CreateHarvestVariables {
  /** The uuid of the log that is weighed: the form only gives the harvest. */
  mushroomLog: string;
  input: {
    harvestedAt: Date;
    weightGrams: number;
    notes?: string;
  };
}

/** The request: the API takes a day, without a time. */
export function mapToRequest({
  mushroomLog,
  input,
}: CreateHarvestVariables): Omit<ApiHarvestsPostData, 'url'> {
  return {
    body: { ...input, mushroomLog, harvestedAt: toDayInputValue(input.harvestedAt) },
  };
}
