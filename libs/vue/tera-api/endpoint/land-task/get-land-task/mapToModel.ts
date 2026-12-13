import type { ApiLandTasksUuidGetResponse } from '@lychen/typescript-tera-api-sdk/generated/tera-api';
import { oneOf, optional, required, toDate } from '@lychen/typescript-api-mapping/mapping';
import {
  LAND_TASK_STATE,
  type LandTask,
} from '@lychen/typescript-front-model-business/land/LandTask';
import type { WithRequired } from '@lychen/typescript-front-model-business/WithRequired';

/** The fields of the task this endpoint always gives. */
export type Model = WithRequired<LandTask, 'id' | 'title'>;

/** The task this endpoint returns, as the front's model. */
export function mapToModel(data: ApiLandTasksUuidGetResponse): Model {
  return {
    id: required(data.uuid, 'land task uuid'),
    title: data.title ?? '',
    startDate: toDate(data.startDate),
    dueDate: toDate(data.dueDate),
    state: oneOf(LAND_TASK_STATE, data.state),
    landId: optional(data.land),
    landAreaId: optional(data.landArea),
    createdAt: toDate(data.createdAt),
    updatedAt: toDate(data.updatedAt),
    // content, the task's rich text, is left out until a screen shows it.
  };
}
