import type { ApiMushroomLogsGetCollectionResponse } from '@lychen/typescript-myko-api-sdk/generated/myko-api';
import type { Collection } from '@lychen/typescript-api-mapping/Collection';
import {
  oneOf,
  optional,
  required,
  toCollection,
  toDate,
} from '@lychen/typescript-api-mapping/mapping';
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

/** The fields of each member of the page this endpoint always gives. */
export type Member = WithRequired<
  MushroomLog,
  'id' | 'label' | 'totalHarvestedGrams' | 'harvestCount'
> & {
  zone: WithRequired<Zone, 'id'>;
  woodSpecies?: WithRequired<WoodSpecies, 'id'>;
  inoculation?: WithRequired<Inoculation, 'id'> & { strain: WithRequired<Strain, 'id'> };
};

/** The page this endpoint returns, as API Platform gives it, its members as the front's model. */
export function mapToModel(data: ApiMushroomLogsGetCollectionResponse): Collection<Member> {
  return toCollection(data, mapToMember);
}

function mapToMember(data: ApiMushroomLogsGetCollectionResponse['member'][number]): Member {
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
