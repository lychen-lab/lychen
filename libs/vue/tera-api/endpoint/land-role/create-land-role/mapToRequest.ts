import type { ApiLandRolesPostData } from '@lychen/typescript-tera-api-sdk/generated/tera-api';
import { withoutUndefined } from '@lychen/typescript-api-mapping/mapping';
import type { LandRoleCreateInput } from '@lychen/typescript-front-model-business/land/LandRole';

/** The request, from the front's input, under the API's names. */
export function mapToRequest(input: LandRoleCreateInput): Omit<ApiLandRolesPostData, 'url'> {
  return {
    body: withoutUndefined({
      land: input.landId,
      name: input.name,
      permissions: input.permissions,
    }),
  };
}
