import type { ApiMushroomLogsUuidGetResponse } from '@lychen/typescript-myko-api-sdk/generated/myko-api';
import { oneOf, optional, required, toDate } from '@lychen/typescript-api-mapping/mapping';
import { fromDayInputValue } from '@lychen/typescript-myko/form/dayInput';
import type { Inoculation } from '@lychen/typescript-front-model-business/mushroom/Inoculation';
import {
  MUSHROOM_LOG_STATE,
  type MushroomLog,
} from '@lychen/typescript-front-model-business/mushroom/MushroomLog';
import type { Strain } from '@lychen/typescript-front-model-business/mushroom/Strain';
import type { WoodSpecies } from '@lychen/typescript-front-model-business/mushroom/WoodSpecies';
import type { Zone } from '@lychen/typescript-front-model-business/mushroom/Zone';
import type { WithRequired } from '@lychen/typescript-front-model-business/WithRequired';

/** The fields of the mushroom log this endpoint always gives. */
export type Model = WithRequired<
  MushroomLog,
  'id' | 'label' | 'totalHarvestedGrams' | 'harvestCount'
> & {
  zone: WithRequired<Zone, 'id'>;
  woodSpecies?: WithRequired<WoodSpecies, 'id'>;
  inoculation?: WithRequired<Inoculation, 'id'> & { strain: WithRequired<Strain, 'id'> };
};

/** The mushroom log this endpoint returns as the front's model. */
export function mapToModel(data: ApiMushroomLogsUuidGetResponse): Model {
  return {
    id: required(data.uuid, 'mushroom log uuid'),
    label: required(data.label, 'mushroom log label'),
    cutAt: fromDayInputValue(data.cutAt ?? ''),
    diameterCm: optional(data.diameterCm),
    lengthCm: optional(data.lengthCm),
    notes: optional(data.notes),
    state: oneOf(MUSHROOM_LOG_STATE, data.state),
    // The API gives its relations by uuid: the rest comes from their own endpoints.
    zone: { id: required(data.zone, 'mushroom log zone') },
    woodSpecies: data.woodSpecies ? { id: data.woodSpecies } : undefined,
    inoculation: data.inoculation
      ? { id: data.inoculation, strain: { id: required(data.strain, 'mushroom log strain') } }
      : undefined,
    totalHarvestedGrams: required(data.totalHarvestedGrams, 'mushroom log harvested weight'),
    harvestCount: required(data.harvestCount, 'mushroom log harvest count'),
    createdAt: toDate(data.createdAt),
    updatedAt: toDate(data.updatedAt),
  };
}
