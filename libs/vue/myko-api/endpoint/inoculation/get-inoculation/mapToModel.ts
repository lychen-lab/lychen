import type { ApiInoculationsUuidGetResponse } from '@lychen/typescript-myko-api-sdk/generated/myko-api';
import { oneOf, optional, required, toDate } from '@lychen/typescript-api-mapping/mapping';
import { fromDayInputValue } from '@lychen/typescript-myko/form/dayInput';
import {
  INOCULATION_METHOD,
  type Inoculation,
} from '@lychen/typescript-front-model-business/mushroom/Inoculation';
import type { MushroomLog } from '@lychen/typescript-front-model-business/mushroom/MushroomLog';
import type { Strain } from '@lychen/typescript-front-model-business/mushroom/Strain';
import type { WithRequired } from '@lychen/typescript-front-model-business/WithRequired';

/** The fields of the inoculation this endpoint always gives. */
export type Model = WithRequired<Inoculation, 'id' | 'inoculatedAt'> & {
  mushroomLog: WithRequired<MushroomLog, 'id'>;
  strain: WithRequired<Strain, 'id'>;
};

/** The inoculation this endpoint returns as the front's model. */
export function mapToModel(data: ApiInoculationsUuidGetResponse): Model {
  return {
    id: required(data.uuid, 'inoculation uuid'),
    inoculatedAt: required(fromDayInputValue(data.inoculatedAt ?? ''), 'inoculation day'),
    method: oneOf(INOCULATION_METHOD, data.method),
    quantity: optional(data.quantity),
    notes: optional(data.notes),
    // The API gives its relations by uuid: the rest comes from their own endpoints.
    mushroomLog: { id: required(data.mushroomLog, 'inoculation mushroom log') },
    strain: { id: required(data.strain, 'inoculation strain') },
    createdAt: toDate(data.createdAt),
    updatedAt: toDate(data.updatedAt),
  };
}
