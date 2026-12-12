import type { ApiLandMemberInvitationsUuidPatchData } from '@lychen/typescript-tera-api-sdk/generated/tera-api';
import { withoutUndefined } from '@lychen/typescript-api-mapping/mapping';
import type { LandMemberInvitationUpdateInput } from '@lychen/typescript-front-model-business/land/LandMemberInvitation';

export interface UpdateLandMemberInvitationVariables {
  id: string;
  /** The fields to change; those left out are kept. */
  input: LandMemberInvitationUpdateInput;
}

/** The request, from the front's input: a JSON Merge Patch of the fields set only. */
export function mapToRequest({
  id,
  input,
}: UpdateLandMemberInvitationVariables): Omit<ApiLandMemberInvitationsUuidPatchData, 'url'> {
  return {
    path: { uuid: id },
    body: withoutUndefined({ landRoles: input.landRoleIds }),
  };
}
