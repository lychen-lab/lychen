import type {
  ApiLandMemberInvitationsbyEmailGetCollectionData,
  ApiLandMemberInvitationsGetCollectionData,
} from '@lychen/typescript-tera-api-sdk/generated/tera-api';
import { createResourceQueryKeys } from '@lychen/vue-api-query/queryKeys';

// A list of invitations is a land's, or an email's: its filters stay undefined while the land
// (or the email) is not known yet.
const keys = createResourceQueryKeys<
  ApiLandMemberInvitationsGetCollectionData['query'] | undefined
>('tera', 'land-member-invitation');

export const landMemberInvitationKeys = {
  ...keys,
  /**
   * The invitations sent to an email, which their invitee reads. Under `lists()`, so that
   * whatever refetches the lists (a mutation's upkeep) refetches them too.
   */
  byEmail: (filters: ApiLandMemberInvitationsbyEmailGetCollectionData['query'] | undefined) =>
    [...keys.lists(), 'by-email', filters] as const,
};
