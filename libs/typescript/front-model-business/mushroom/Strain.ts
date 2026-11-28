import type { WithRequired } from '../WithRequired';
import type { FungusSpecies } from './FungusSpecies';

/**
 * A strain of a species, from a person's own catalogue (`M3782`, from such a supplier). Every
 * field is optional: an endpoint says which ones it gives, a component which ones it needs
 * (`WithRequired`).
 */
export interface Strain {
  id?: string;
  /** The name or reference of the strain, such as `M3782`. */
  name?: string;
  supplier?: string;
  notes?: string;
  fungusSpecies?: FungusSpecies;
  createdAt?: Date;
  updatedAt?: Date;
}

/**
 * What the strain form gives.
 *
 * An optional field the person left blank is a key set to `undefined`, never a missing key: on an
 * edit, the request clears it (`null`), and a mapper must not drop the key (`withoutUndefined`).
 */
export interface StrainInput {
  /** Only its `id` is sent. */
  fungusSpecies: WithRequired<NonNullable<Strain['fungusSpecies']>, 'id'>;
  name: NonNullable<Strain['name']>;
  supplier?: Strain['supplier'];
  notes?: Strain['notes'];
}
