import type { ApiInoculationsPostData } from '@lychen/typescript-myko-api-sdk/generated/myko-api';
import { toDayInputValue } from '@lychen/typescript-myko/form/dayInput';

export interface CreateInoculationVariables {
  /** The uuid of the log to inoculate: the form only gives the inoculation. */
  mushroomLog: string;
  input: {
    /** The uuid of the strain. */
    strain: string;
    inoculatedAt: Date;
    method: NonNullable<ApiInoculationsPostData['body']['method']>;
    quantity?: number;
    notes?: string;
  };
}

/** The request: the API takes a day, without a time. */
export function mapToRequest({
  mushroomLog,
  input,
}: CreateInoculationVariables): Omit<ApiInoculationsPostData, 'url'> {
  return {
    body: { ...input, mushroomLog, inoculatedAt: toDayInputValue(input.inoculatedAt) },
  };
}
