import type { PersonName } from '../person/PersonName';
import type { WithRequired } from '../WithRequired';
import type { LandMemberPermission } from './LandMemberPermission';
import type { LandRole } from './LandRole';

/**
 * A person's membership of a land: their roles, hence what they may do there. Every field is
 * optional: an endpoint says which ones it gives, a component which ones it needs
 * (`WithRequired`).
 */
export interface LandMember {
  id?: string;
  /** The member's name, as the other members see it. */
  person?: PersonName;
  joinedAt?: Date;
  /** The member who created the land: they may do anything there, whatever their roles. */
  owner?: boolean;
  landId?: string;
  landRoles?: WithRequired<LandRole, 'id'>[];
  /** Every permission their roles grant. A permission this front does not know yet is left out. */
  permissions?: LandMemberPermission[];
}

/** The fields to change; those left out are kept. */
export interface LandMemberUpdateInput {
  /** The roles the member holds from now on, the others taken back. */
  landRoleIds?: NonNullable<LandRole['id']>[];
}
