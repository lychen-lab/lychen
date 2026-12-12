import type { ApiLandMemberInvitationsPostData } from '@lychen/typescript-tera-api-sdk/generated/tera-api';
import { withoutUndefined } from '@lychen/typescript-api-mapping/mapping';
import type { LandMemberInvitationCreateInput } from '@lychen/typescript-front-model-business/land/LandMemberInvitation';

/** The request, from the front's input, under the API's names. */
export function mapToRequest(
  input: LandMemberInvitationCreateInput,
): Omit<ApiLandMemberInvitationsPostData, 'url'> {
  return {
    body: withoutUndefined({
      land: input.landId,
      email: input.email,
      landRoles: input.landRoleIds,
    }),
  };
}
