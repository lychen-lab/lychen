import type { AreaType } from '@lychen/typescript-front-model-business/area/AreaType';

/** The radii a search around a point offers, in km: the API takes 1 to 200. */
export const SEARCH_RADII_KM = [5, 10, 25, 50, 100] as const;

/** The API's own default radius, in km. */
export const DEFAULT_SEARCH_RADIUS_KM = 10;

/** The smallest surfaces to share a search offers, in m². */
export const MIN_SURFACES = [10, 50, 100, 500, 1000] as const;

/** A point to search around, to about a kilometre. */
export interface SearchPoint {
  latitude: number;
  longitude: number;
}

/**
 * What a search of proposals narrows to, beyond its city, activity and order: a kind of space, a
 * smallest surface to share, and a point with a radius. Left out, a filter keeps everything.
 */
export interface LandProposalSearchFilters {
  areaType?: AreaType;
  /** In m². */
  minSurface?: number;
  near?: SearchPoint;
  /** In km, for `near`. */
  radius: number;
}
