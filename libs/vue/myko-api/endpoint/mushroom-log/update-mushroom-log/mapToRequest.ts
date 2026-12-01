import type { ApiMushroomLogsUuidPatchData } from '@lychen/typescript-myko-api-sdk/generated/myko-api';
import { toDayInputValue } from '@lychen/typescript-myko/form/dayInput';
import type { MushroomLogInput } from '@lychen/typescript-front-model-business/mushroom/MushroomLog';

export interface UpdateMushroomLogVariables {
  id: string;
  /** What the form gives: the whole mushroom log, as it is to become. */
  input: MushroomLogInput;
}

/**
 * The request, from the front's input: a JSON Merge Patch where an optional field the person
 * left blank is `null`, so that the API clears it rather than keeps it.
 */
export function mapToRequest({
  id,
  input,
}: UpdateMushroomLogVariables): Omit<ApiMushroomLogsUuidPatchData, 'url'> {
  return {
    path: { uuid: id },
    body: {
      zone: input.zone.id,
      label: input.label,
      woodSpecies: input.woodSpecies?.id ?? null,
      cutAt: input.cutAt ? toDayInputValue(input.cutAt) : null,
      diameterCm: input.diameterCm ?? null,
      lengthCm: input.lengthCm ?? null,
      notes: input.notes ?? null,
    },
  };
}
