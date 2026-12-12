import type { LandMemberInvitationRefuseResponse } from '@lychen/typescript-tera-api-sdk/generated/tera-api';
import { oneOf, optional, required, toDate } from '@lychen/typescript-api-mapping/mapping';
import {
  LAND_MEMBER_INVITATION_STATE,
  type LandMemberInvitation,
} from '@lychen/typescript-front-model-business/land/LandMemberInvitation';
import type { WithRequired } from '@lychen/typescript-front-model-business/WithRequired';

/** The fields of the invitation this endpoint always gives. */
export type Model = WithRequired<LandMemberInvitation, 'id' | 'email' | 'landRoles'>;

/** The invitation, once the `refuse` transition applied, as the front's model. */
export function mapToModel(data: LandMemberInvitationRefuseResponse): Model {
  return {
    id: required(data.uuid, 'land member invitation uuid'),
    email: data.email ?? '',
    state: oneOf(LAND_MEMBER_INVITATION_STATE, data.state),
    // The land's name too: the invitee is not a member of it yet.
    land: { id: optional(data.land), name: optional(data.landName) },
    // The API gives the roles' ids and, in the same order, their names.
    landRoles: (data.landRoles ?? []).map((id, index) => ({
      id,
      name: data.landRoleNames?.[index],
    })),
    acceptedAt: toDate(data.acceptedAt),
    refusedAt: toDate(data.refusedAt),
    createdAt: toDate(data.createdAt),
  };
}
