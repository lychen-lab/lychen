import type { ApiLandRolesUuidPatchResponse } from '@lychen/typescript-tera-api-sdk/generated/tera-api';
import { oneOf, optional, required, toArray, toDate } from '@lychen/typescript-api-mapping/mapping';
import { LAND_MEMBER_PERMISSION } from '@lychen/typescript-front-model-business/land/LandMemberPermission';
import type { LandRole } from '@lychen/typescript-front-model-business/land/LandRole';
import type { WithRequired } from '@lychen/typescript-front-model-business/WithRequired';

/** The fields of the role this endpoint always gives. */
export type Model = WithRequired<LandRole, 'id' | 'name' | 'permissions'>;

/** The changed role as the front's model. */
export function mapToModel(data: ApiLandRolesUuidPatchResponse): Model {
  return {
    id: required(data.uuid, 'land role uuid'),
    name: data.name ?? '',
    permissions: toArray(data.permissions, (permission) =>
      oneOf(LAND_MEMBER_PERMISSION, permission),
    ).filter((permission) => permission !== undefined),
    position: optional(data.position),
    landId: optional(data.land),
    landMemberIds: data.landMembers ?? [],
    createdAt: toDate(data.createdAt),
    updatedAt: toDate(data.updatedAt),
  };
}
