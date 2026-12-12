import type { ApiLandTasksPostData } from '@lychen/typescript-tera-api-sdk/generated/tera-api';
import { withoutUndefined } from '@lychen/typescript-api-mapping/mapping';
import type { LandTaskCreateInput } from '@lychen/typescript-front-model-business/land/LandTask';

/** The request, from the front's input, under the API's names. */
export function mapToRequest(input: LandTaskCreateInput): Omit<ApiLandTasksPostData, 'url'> {
  return {
    body: withoutUndefined({
      land: input.landId,
      title: input.title,
      startDate: input.startDate?.toISOString(),
      dueDate: input.dueDate?.toISOString(),
      landArea: input.landAreaId,
    }),
  };
}
