import type { LandMemberInvitationCheckEmailUnicityResponse } from '@lychen/typescript-tera-api-sdk/generated/tera-api';
import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation } from '@tanstack/vue-query';
import { useTeraApi } from '../../../client/useTeraApi';

export interface CheckLandMemberInvitationEmailVariables {
  email: string;
  /** The uuid of the land. */
  land: string;
}

/**
 * Whether an email may still be invited to a land (no invitation to it has it yet),
 * `GET /api/land_member_invitations/check_email_unicity`. A check a form runs on demand, as a
 * field's validator, with `mutateAsync`: a mutation, since nothing is cached and nothing it
 * answers goes stale in the cache.
 */
export function useCheckLandMemberInvitationEmail(
  options: ApiMutationOptions<
    LandMemberInvitationCheckEmailUnicityResponse,
    CheckLandMemberInvitationEmailVariables
  > = {},
) {
  const { api } = useTeraApi();

  return useMutation({
    ...options,
    async mutationFn({ email, land }: CheckLandMemberInvitationEmailVariables) {
      const { data } = await api.landMemberInvitationCheckEmailUnicity({
        query: { email, land },
        throwOnError: true,
      });
      return data;
    },
  });
}
