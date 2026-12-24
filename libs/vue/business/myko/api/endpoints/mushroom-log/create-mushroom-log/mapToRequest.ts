import type { ApiMushroomLogsPostData } from '@lychen/typescript-myko-api-sdk/generated/myko-api';
import { toDayInputValue } from '@lychen/typescript-myko/form/dayInput';

export interface CreateMushroomLogVariables {
  /** The uuid of the zone. */
  zone: string;
  label: string;
  /** The uuid of the wood species. */
  woodSpecies?: string;
  cutAt?: Date;
  diameterCm?: number;
  lengthCm?: number;
  notes?: string;
}

/** The request: the API takes a day, without a time. */
export function mapToRequest(
  input: CreateMushroomLogVariables,
): Omit<ApiMushroomLogsPostData, 'url'> {
  return {
    body: { ...input, cutAt: input.cutAt && toDayInputValue(input.cutAt) },
  };
}
