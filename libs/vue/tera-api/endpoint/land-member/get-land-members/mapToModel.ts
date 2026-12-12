import type { ApiLandMembersGetCollectionResponse } from '@lychen/typescript-tera-api-sdk/generated/tera-api';
import type { Collection } from '@lychen/typescript-api-mapping/Collection';
import {
  oneOf,
  optional,
  required,
  toArray,
  toCollection,
  toDate,
} from '@lychen/typescript-api-mapping/mapping';
import type { LandMember } from '@lychen/typescript-front-model-business/land/LandMember';
import { LAND_MEMBER_PERMISSION } from '@lychen/typescript-front-model-business/land/LandMemberPermission';
import type { WithRequired } from '@lychen/typescript-front-model-business/WithRequired';

/** The fields of each member of the page this endpoint always gives. */
export type Member = WithRequired<
  LandMember,
  'id' | 'person' | 'owner' | 'permissions' | 'landRoles'
>;

/** The page this endpoint returns, as API Platform gives it, its members as the front's model. */
export function mapToModel(data: ApiLandMembersGetCollectionResponse): Collection<Member> {
  return toCollection(data, mapToMember);
}

function mapToMember(data: ApiLandMembersGetCollectionResponse['member'][number]): Member {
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
