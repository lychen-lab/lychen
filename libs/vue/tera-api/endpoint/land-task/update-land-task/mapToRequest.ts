import type { ApiLandTasksUuidPatchData } from '@lychen/typescript-tera-api-sdk/generated/tera-api';
import { withoutUndefined } from '@lychen/typescript-api-mapping/mapping';
import type { LandTaskUpdateInput } from '@lychen/typescript-front-model-business/land/LandTask';

export interface UpdateLandTaskVariables {
  id: string;
  /** The fields to change; those left out are kept. */
  input: LandTaskUpdateInput;
}

/** The request, from the front's input: a JSON Merge Patch of the fields set only. */
export function mapToRequest({
  id,
  input,
}: UpdateLandTaskVariables): Omit<ApiLandTasksUuidPatchData, 'url'> {
  return {
    path: { uuid: id },
    body: withoutUndefined({
      title: input.title,
      startDate: input.startDate?.toISOString(),
      dueDate: input.dueDate?.toISOString(),
      landArea: input.landAreaId,
    }),
  };
}
