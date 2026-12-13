import type { ApiLandTasksGetCollectionResponse } from '@lychen/typescript-tera-api-sdk/generated/tera-api';
import type { Collection } from '@lychen/typescript-api-mapping/Collection';
import {
  oneOf,
  optional,
  required,
  toCollection,
  toDate,
} from '@lychen/typescript-api-mapping/mapping';
import {
  LAND_TASK_STATE,
  type LandTask,
} from '@lychen/typescript-front-model-business/land/LandTask';
import type { WithRequired } from '@lychen/typescript-front-model-business/WithRequired';

/** The fields of each member of the page this endpoint always gives. */
export type Member = WithRequired<LandTask, 'id' | 'title'>;

/** The page this endpoint returns, as API Platform gives it, its members as the front's model. */
export function mapToModel(data: ApiLandTasksGetCollectionResponse): Collection<Member> {
  return toCollection(data, mapToMember);
}

function mapToMember(data: ApiLandTasksGetCollectionResponse['member'][number]): Member {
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
