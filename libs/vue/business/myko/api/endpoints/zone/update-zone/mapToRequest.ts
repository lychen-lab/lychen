import type { ApiZonesUuidPatchData } from '@lychen/typescript-myko-api-sdk/generated/myko-api';

export interface UpdateZoneVariables {
  uuid: string;
  /** What the form gives: the whole zone, as it is to become. */
  input: {
    name: string;
    description?: string;
  };
}

/**
 * The request: a JSON Merge Patch of the whole form. A field the person cleared is sent as `null`:
 * left out, it would keep its old value.
 */
export function mapToRequest({
  uuid,
  input,
}: UpdateZoneVariables): Omit<ApiZonesUuidPatchData, 'url'> {
  return {
    path: { uuid },
    body: {
      name: input.name,
      description: input.description ?? null,
    },
  };
}
