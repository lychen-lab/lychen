import type { ApiLandTasksUuidPatchData } from '@lychen/typescript-tera-api-sdk/generated/tera-api';

export interface UpdateLandTaskVariables {
  uuid: string;
  /** The fields to change; those left out are kept. */
  input: {
    title?: string;
    startDate?: Date;
    dueDate?: Date;
    /** The uuid of the area it is done in, if any. */
    landArea?: string;
  };
}

/** The request: the API takes its dates as ISO 8601 strings. */
export function mapToRequest({
  uuid,
  input,
}: UpdateLandTaskVariables): Omit<ApiLandTasksUuidPatchData, 'url'> {
  return {
    path: { uuid },
    body: {
      ...input,
      startDate: input.startDate?.toISOString(),
      dueDate: input.dueDate?.toISOString(),
    },
  };
}
