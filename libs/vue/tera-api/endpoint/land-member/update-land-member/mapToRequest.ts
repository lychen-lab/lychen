import type { ApiLandMembersUuidPatchData } from '@lychen/typescript-tera-api-sdk/generated/tera-api';
import { withoutUndefined } from '@lychen/typescript-api-mapping/mapping';
import type { LandMemberUpdateInput } from '@lychen/typescript-front-model-business/land/LandMember';

export interface UpdateLandMemberVariables {
  id: string;
  /** The fields to change; those left out are kept. */
  input: LandMemberUpdateInput;
}

/** The request, from the front's input: a JSON Merge Patch of the fields set only. */
export function mapToRequest({
  id,
  input,
}: UpdateLandMemberVariables): Omit<ApiLandMembersUuidPatchData, 'url'> {
  return {
    path: { uuid: id },
    body: withoutUndefined({ landRoles: input.landRoleIds }),
  };
}
