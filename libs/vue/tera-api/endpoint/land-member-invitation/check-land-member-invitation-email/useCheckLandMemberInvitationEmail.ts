import type { LandMemberInvitation } from '@lychen/typescript-front-model-business/land/LandMemberInvitation';
import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation } from '@tanstack/vue-query';
import { useTeraApi } from '../../../client/useTeraApi';
import { mapToModel, type Model } from './mapToModel';

export interface CheckLandMemberInvitationEmailVariables {
  email: NonNullable<LandMemberInvitation['email']>;
  landId: string;
}

/**
 * Whether an email may still be invited to a land (no invitation to it has it yet),
 * `GET /api/land_member_invitations/check_email_unicity`. A check a form runs on demand, as a
 * field's validator, with `mutateAsync`: a mutation, since nothing is cached and nothing it
 * answers goes stale in the cache.
 */
export function useCheckLandMemberInvitationEmail(
  options: ApiMutationOptions<Model, CheckLandMemberInvitationEmailVariables> = {},
) {
  const { api } = useTeraApi();

  return useMutation({
    ...options,
    async mutationFn({ email, landId }: CheckLandMemberInvitationEmailVariables) {
      const { data } = await api.landMemberInvitationCheckEmailUnicity({
        query: { email, land: landId },
        throwOnError: true,
      });
      return mapToModel(data);
    },
  });
}
