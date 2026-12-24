import type { ApiMushroomLogsUuidPatchData } from '@lychen/typescript-myko-api-sdk/generated/myko-api';
import { toDayInputValue } from '@lychen/typescript-myko/form/dayInput';

export interface UpdateMushroomLogVariables {
  uuid: string;
  /** What the form gives: the whole mushroom log, as it is to become. */
  input: {
    /** The uuid of the zone. */
    zone: string;
    label: string;
    /** The uuid of the wood species. */
    woodSpecies?: string;
    cutAt?: Date;
    diameterCm?: number;
    lengthCm?: number;
    notes?: string;
  };
}

/**
 * The request: a JSON Merge Patch of the whole form. A field the person cleared is sent as `null`:
 * left out, it would keep its old value.
 */
export function mapToRequest({
  uuid,
  input,
}: UpdateMushroomLogVariables): Omit<ApiMushroomLogsUuidPatchData, 'url'> {
  return {
    path: { uuid },
    body: {
      zone: input.zone,
      label: input.label,
      woodSpecies: input.woodSpecies ?? null,
      cutAt: input.cutAt ? toDayInputValue(input.cutAt) : null,
      diameterCm: input.diameterCm ?? null,
      lengthCm: input.lengthCm ?? null,
      notes: input.notes ?? null,
    },
  };
}
