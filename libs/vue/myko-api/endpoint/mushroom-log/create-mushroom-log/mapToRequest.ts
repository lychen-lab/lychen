import type { ApiMushroomLogsPostData } from '@lychen/typescript-myko-api-sdk/generated/myko-api';
import { withoutUndefined } from '@lychen/typescript-api-mapping/mapping';
import { toDayInputValue } from '@lychen/typescript-myko/form/dayInput';
import type { MushroomLogInput } from '@lychen/typescript-front-model-business/mushroom/MushroomLog';

/** The request, from the front's input, under the API's names. */
export function mapToRequest(input: MushroomLogInput): Omit<ApiMushroomLogsPostData, 'url'> {
  return {
    body: withoutUndefined({
      zone: input.zone.id,
      label: input.label,
      woodSpecies: input.woodSpecies?.id,
      cutAt: input.cutAt && toDayInputValue(input.cutAt),
      diameterCm: input.diameterCm,
      lengthCm: input.lengthCm,
      notes: input.notes,
    }),
  };
}
