import type { LandMemberPermission } from './LandMemberPermission';

/**
 * A role of a land: the permissions its members get. Every field is optional: an endpoint says
 * which ones it gives, a component which ones it needs (`WithRequired`).
 */
export interface LandRole {
  id?: string;
  name?: string;
  /** A permission this front does not know yet is not here but in `unknownPermissions`. */
  permissions?: LandMemberPermission[];
  /** The codes of the permissions this front does not know yet, for an edit to keep them. */
  unknownPermissions?: string[];
  /** Its rank among the land's roles, the first first. */
  position?: number;
  landId?: string;
  /** The members who hold it. */
  landMemberIds?: string[];
  createdAt?: Date;
  updatedAt?: Date;
}

/** What the creation form gives, with the land the role belongs to. */
export interface LandRoleCreateInput {
  landId: NonNullable<LandRole['landId']>;
  name: NonNullable<LandRole['name']>;
  permissions?: LandRole['permissions'];
}

/**
 * The fields to change; those left out are kept. `permissions` replaces the whole list: it comes
 * with the role's `unknownPermissions`, which the role would lose otherwise.
 */
export type LandRoleUpdateInput = Partial<Omit<LandRoleCreateInput, 'landId'>> &
  Pick<LandRole, 'unknownPermissions'>;
