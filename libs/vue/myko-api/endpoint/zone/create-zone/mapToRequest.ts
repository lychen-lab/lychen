import type { ApiZonesPostData } from '@lychen/typescript-myko-api-sdk/generated/myko-api';
import { withoutUndefined } from '@lychen/typescript-api-mapping/mapping';
import type { ZoneInput } from '@lychen/typescript-front-model-business/mushroom/Zone';

/** The request, from the front's input, under the API's names. */
export function mapToRequest(input: ZoneInput): Omit<ApiZonesPostData, 'url'> {
  return {
    body: withoutUndefined({
      name: input.name,
      description: input.description,
    }),
  };
}
