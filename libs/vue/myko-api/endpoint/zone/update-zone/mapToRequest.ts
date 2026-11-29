import type { ApiZonesUuidPatchData } from '@lychen/typescript-myko-api-sdk/generated/myko-api';
import type { ZoneInput } from '@lychen/typescript-front-model-business/mushroom/Zone';

export interface UpdateZoneVariables {
  id: string;
  /** What the form gives: the whole zone, as it is to become. */
  input: ZoneInput;
}

/**
 * The request, from the front's input: a JSON Merge Patch where an optional field the person
 * left blank is `null`, so that the API clears it rather than keeps it.
 */
export function mapToRequest({
  id,
  input,
}: UpdateZoneVariables): Omit<ApiZonesUuidPatchData, 'url'> {
  return {
    path: { uuid: id },
    body: {
      name: input.name,
      description: input.description ?? null,
    },
  };
}
