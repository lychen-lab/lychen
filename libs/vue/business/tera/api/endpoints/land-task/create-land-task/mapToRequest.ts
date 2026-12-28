import type { ApiLandTasksPostData } from '@lychen/typescript-tera-api-sdk/generated/tera-api';

export interface CreateLandTaskVariables {
  /** The uuid of the land the task belongs to. */
  land: string;
  title: string;
  startDate?: Date;
  dueDate?: Date;
  /** The uuid of the area it is done in, if any. */
  landArea?: string;
}

/** The request: the API takes its dates as ISO 8601 strings. */
export function mapToRequest(input: CreateLandTaskVariables): Omit<ApiLandTasksPostData, 'url'> {
  return {
    body: {
      ...input,
      startDate: input.startDate?.toISOString(),
      dueDate: input.dueDate?.toISOString(),
    },
  };
}
