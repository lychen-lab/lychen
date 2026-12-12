/**
 * A greenhouse of a land, holding some of its areas. Every field is optional: an endpoint says
 * which ones it gives, a component which ones it needs (`WithRequired`).
 */
export interface LandGreenhouse {
  id?: string;
  name?: string;
  constructionDate?: Date;
  landId?: string;
  /** The areas it holds. */
  landAreaIds?: string[];
  createdAt?: Date;
  updatedAt?: Date;
}
