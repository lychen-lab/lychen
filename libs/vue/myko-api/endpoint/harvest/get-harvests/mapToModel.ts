import type { ApiHarvestsGetCollectionResponse } from '@lychen/typescript-myko-api-sdk/generated/myko-api';
import type { Collection } from '@lychen/typescript-api-mapping/Collection';
import { optional, required, toCollection, toDate } from '@lychen/typescript-api-mapping/mapping';
import { fromDayInputValue } from '@lychen/typescript-myko/form/dayInput';
import type { Harvest } from '@lychen/typescript-front-model-business/mushroom/Harvest';
import type { MushroomLog } from '@lychen/typescript-front-model-business/mushroom/MushroomLog';
import type { WithRequired } from '@lychen/typescript-front-model-business/WithRequired';

/** The fields of each member of the page this endpoint always gives. */
export type Member = WithRequired<Harvest, 'id' | 'harvestedAt' | 'weightGrams'> & {
  mushroomLog: WithRequired<MushroomLog, 'id'>;
};

/** The page this endpoint returns, as API Platform gives it, its members as the front's model. */
export function mapToModel(data: ApiHarvestsGetCollectionResponse): Collection<Member> {
  return toCollection(data, mapToMember);
}

function mapToMember(data: ApiHarvestsGetCollectionResponse['member'][number]): Member {
  return {
    id: required(data.uuid, 'harvest uuid'),
    harvestedAt: required(fromDayInputValue(data.harvestedAt ?? ''), 'harvest day'),
    weightGrams: required(data.weightGrams, 'harvest weight'),
    notes: optional(data.notes),
    // The API gives the log by uuid.
    mushroomLog: { id: required(data.mushroomLog, 'harvest mushroom log') },
    createdAt: toDate(data.createdAt),
  };
}
