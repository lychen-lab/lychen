import type { ApiLandRolesGetCollectionResponse } from '@lychen/typescript-tera-api-sdk/generated/tera-api';
import type { Collection } from '@lychen/typescript-api-mapping/Collection';
import {
  oneOf,
  optional,
  required,
  toArray,
  toCollection,
  toDate,
} from '@lychen/typescript-api-mapping/mapping';
import { LAND_MEMBER_PERMISSION } from '@lychen/typescript-front-model-business/land/LandMemberPermission';
import type { LandRole } from '@lychen/typescript-front-model-business/land/LandRole';
import type { WithRequired } from '@lychen/typescript-front-model-business/WithRequired';

/** The fields of each member of the page this endpoint always gives. */
export type Member = WithRequired<LandRole, 'id' | 'name' | 'permissions' | 'unknownPermissions'>;

/** The page this endpoint returns, as API Platform gives it, its members as the front's model. */
export function mapToModel(data: ApiLandRolesGetCollectionResponse): Collection<Member> {
  return toCollection(data, mapToMember);
}

function mapToMember(data: ApiLandRolesGetCollectionResponse['member'][number]): Member {
  return {
    id: required(data.uuid, 'land role uuid'),
    name: data.name ?? '',
    permissions: toArray(data.permissions, (permission) =>
      oneOf(LAND_MEMBER_PERMISSION, permission),
    ).filter((permission) => permission !== undefined),
    unknownPermissions: (data.permissions ?? []).filter(
      (permission) => !oneOf(LAND_MEMBER_PERMISSION, permission),
    ),
    position: optional(data.position),
    landId: optional(data.land),
    landMemberIds: data.landMembers ?? [],
    createdAt: toDate(data.createdAt),
    updatedAt: toDate(data.updatedAt),
  };
}
