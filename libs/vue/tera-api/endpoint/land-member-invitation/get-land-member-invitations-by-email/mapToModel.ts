import type { ApiLandMemberInvitationsbyEmailGetCollectionResponse } from '@lychen/typescript-tera-api-sdk/generated/tera-api';
import type { Collection } from '@lychen/typescript-api-mapping/Collection';
import {
  oneOf,
  optional,
  required,
  toCollection,
  toDate,
} from '@lychen/typescript-api-mapping/mapping';
import {
  LAND_MEMBER_INVITATION_STATE,
  type LandMemberInvitation,
} from '@lychen/typescript-front-model-business/land/LandMemberInvitation';
import type { WithRequired } from '@lychen/typescript-front-model-business/WithRequired';

/** The fields of each member of the page this endpoint always gives. */
export type Member = WithRequired<LandMemberInvitation, 'id' | 'email' | 'landRoles'>;

/** The page this endpoint returns, as API Platform gives it, its members as the front's model. */
export function mapToModel(
  data: ApiLandMemberInvitationsbyEmailGetCollectionResponse,
): Collection<Member> {
  return toCollection(data, mapToMember);
}

function mapToMember(
  data: ApiLandMemberInvitationsbyEmailGetCollectionResponse['member'][number],
): Member {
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
