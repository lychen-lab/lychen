/**
 * A place where mushrooms grow: undergrowth, cellar, greenhouse, yard. Every field is optional:
 * an endpoint says which ones it gives, a component which ones it needs (`WithRequired`).
 */
export interface Zone {
  id?: string;
  name?: string;
  description?: string;
  createdAt?: Date;
  updatedAt?: Date;
}

/**
 * What the zone form gives.
 *
 * An optional field the person left blank is a key set to `undefined`, never a missing key: on an
 * edit, the request clears it (`null`), and a mapper must not drop the key (`withoutUndefined`).
 */
export interface ZoneInput {
  name: NonNullable<Zone['name']>;
  description?: Zone['description'];
}
