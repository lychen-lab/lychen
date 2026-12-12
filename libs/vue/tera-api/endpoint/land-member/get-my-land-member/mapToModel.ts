import type { LandMemberMeResponse } from '@lychen/typescript-tera-api-sdk/generated/tera-api';
import { oneOf, optional, required, toArray, toDate } from '@lychen/typescript-api-mapping/mapping';
import type { LandMember } from '@lychen/typescript-front-model-business/land/LandMember';
import { LAND_MEMBER_PERMISSION } from '@lychen/typescript-front-model-business/land/LandMemberPermission';
import type { WithRequired } from '@lychen/typescript-front-model-business/WithRequired';

/** The fields of the membership this endpoint always gives. */
export type Model = WithRequired<
  LandMember,
  'id' | 'person' | 'owner' | 'permissions' | 'landRoles'
>;

/** The user's membership this endpoint returns, as the front's model. */
export function mapToModel(data: LandMemberMeResponse): Model {
  return {
    id: required(data.uuid, 'land member uuid'),
    person: {
      firstName: optional(data.personGivenName),
      lastName: optional(data.personFamilyName),
    },
    joinedAt: toDate(data.joinedAt),
    owner: data.owner ?? false,
    landId: optional(data.land),
    // The API gives the roles' ids and, in the same order, their names.
    landRoles: (data.landRoles ?? []).map((id, index) => ({
      id,
      name: data.landRoleNames?.[index],
    })),
    permissions: toArray(data.permissions, (permission) =>
      oneOf(LAND_MEMBER_PERMISSION, permission),
    ).filter((permission) => permission !== undefined),
    // landMemberSetting, the member's own settings, is left out until a screen needs it.
  };
}
