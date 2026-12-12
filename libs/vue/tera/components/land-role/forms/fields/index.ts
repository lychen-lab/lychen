import type { LandRole } from '@lychen/typescript-front-model-business/land/LandRole';
import type { WithRequired } from '@lychen/typescript-front-model-business/WithRequired';

// A role FormFieldTeraLandRole holds: its id, which the forms send, and its name, which it shows.
export type LandRoleOption = WithRequired<Pick<LandRole, 'id' | 'name'>, 'id'>;

// The options of some roles: those of the land, which the field offers, or those of a member or an
// invitation, the default selection of its update form. Only what an option holds, so that a form
// tells a selection put back as it was from a changed one.
export function toLandRoleOptions(
  landRoles: WithRequired<LandRole, 'id'>[] | undefined,
): LandRoleOption[] {
  return (landRoles ?? []).map(({ id, name }) => ({ id, name }));
}
