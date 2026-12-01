import type { ApiMushroomLogsUuidstartFruitingPatchResponse } from '@lychen/typescript-myko-api-sdk/generated/myko-api';
import { oneOf, required } from '@lychen/typescript-api-mapping/mapping';
import {
  MUSHROOM_LOG_STATE,
  type MushroomLog,
} from '@lychen/typescript-front-model-business/mushroom/MushroomLog';
import type { WithRequired } from '@lychen/typescript-front-model-business/WithRequired';

/** The fields of the mushroom log this endpoint always gives. */
export type Model = WithRequired<MushroomLog, 'id'>;

/**
 * Where the fruiting log stands: the API answers with the whole log, the front only needs which
 * one and its state.
 */
export function mapToModel(data: ApiMushroomLogsUuidstartFruitingPatchResponse): Model {
  return {
    id: required(data.uuid, 'mushroom log uuid'),
    state: oneOf(MUSHROOM_LOG_STATE, data.state),
  };
}
