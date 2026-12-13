import type { ApiLandRolesUuidPatchData } from '@lychen/typescript-tera-api-sdk/generated/tera-api';
import { withoutUndefined } from '@lychen/typescript-api-mapping/mapping';
import type { LandRoleUpdateInput } from '@lychen/typescript-front-model-business/land/LandRole';

export interface UpdateLandRoleVariables {
  id: string;
  /** The fields to change; those left out are kept. */
  input: LandRoleUpdateInput;
}

/** The request, from the front's input: a JSON Merge Patch of the fields set only. */
export function mapToRequest({
  id,
  input,
}: UpdateLandRoleVariables): Omit<ApiLandRolesUuidPatchData, 'url'> {
  return {
    path: { uuid: id },
    body: withoutUndefined({
      name: input.name,
      permissions: toPermissions(input),
    }),
  };
}

/** The role's whole list, as the API replaces it: the codes the front does not know included. */
function toPermissions({ permissions, unknownPermissions = [] }: LandRoleUpdateInput) {
  return permissions && [...permissions, ...(unknownPermissions as typeof permissions)];
}
