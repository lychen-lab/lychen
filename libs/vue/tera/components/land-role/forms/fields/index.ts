import type { LandRoleJsonld } from '@lychen/typescript-tera-api-sdk/generated/tera-api';

// A role FormFieldTeraLandRole holds: its uuid, which the forms send, and its name, which it shows.
export type LandRoleOption = Pick<LandRoleJsonld, 'name'> & {
  uuid: NonNullable<LandRoleJsonld['uuid']>;
};

// The roles of a member or an invitation, from its `landRoles` (uuids) and its `landRoleNames`
// (their names, in the same order): the default selection of its update form.
export function toLandRoleOptions(
  uuids: string[] | undefined,
  names: string[] | undefined,
): LandRoleOption[] {
  return (uuids ?? []).map((uuid, index) => ({ uuid, name: names?.[index] }));
}
