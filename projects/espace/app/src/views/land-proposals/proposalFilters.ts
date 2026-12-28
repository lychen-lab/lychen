import {
  DEFAULT_SEARCH_RADIUS_KM,
  type LandProposalSearchFilters,
  type SearchPoint,
} from '@lychen/vue-business-espace-core/area-proposal/components/filters/landProposalFilters';
import {
  AREA_TYPE,
  type AreaType,
} from '@lychen/vue-business-espace-core/area-proposal/immutable/areaType';
import type { LocationQuery, LocationQueryRaw, LocationQueryValue } from 'vue-router';

/**
 * The URL's names of the filters on the proposals' details, next to those of every listing
 * (`useCollectionFilters`: `city`, `activity`, `order`).
 */
const KEYS = { areaType: 'type', minSurface: 'surface', near: 'near', radius: 'radius' } as const;

/** The API's bounds of a radius, in km. */
const RADIUS_BOUNDS = { min: 1, max: 200 } as const;

/**
 * A point is kept to two decimals, about a kilometre, as the API gives the listings': the URL,
 * which may be shared, says no more of where the person stands.
 */
const POINT_PRECISION = 100;

function single(value: LocationQueryValue | LocationQueryValue[] | undefined): string {
  return (Array.isArray(value) ? value[0] : value) ?? '';
}

function round(coordinate: number): number {
  return Math.round(coordinate * POINT_PRECISION) / POINT_PRECISION;
}

/** A point written `lat,lng`, within the earth's bounds, or undefined. */
export function parsePoint(text: string): SearchPoint | undefined {
  const match = /^(-?\d{1,2}(?:\.\d+)?),(-?\d{1,3}(?:\.\d+)?)$/.exec(text.trim());
  if (!match) {
    return undefined;
  }
  const latitude = Number(match[1]);
  const longitude = Number(match[2]);
  if (Math.abs(latitude) > 90 || Math.abs(longitude) > 180) {
    return undefined;
  }
  return { latitude: round(latitude), longitude: round(longitude) };
}

export function formatPoint(point: SearchPoint): string {
  return `${round(point.latitude)},${round(point.longitude)}`;
}

/** The filters a URL carries; anything it cannot read is left out, as if absent. */
export function readProposalFilters(query: LocationQuery): LandProposalSearchFilters {
  const areaType = Object.values(AREA_TYPE).find((type) => type === single(query[KEYS.areaType]));
  const surface = Number.parseInt(single(query[KEYS.minSurface]), 10);
  const radius = Number.parseInt(single(query[KEYS.radius]), 10);

  return {
    areaType,
    minSurface: surface > 0 ? surface : undefined,
    near: parsePoint(single(query[KEYS.near])),
    radius:
      radius >= RADIUS_BOUNDS.min && radius <= RADIUS_BOUNDS.max
        ? radius
        : DEFAULT_SEARCH_RADIUS_KM,
  };
}

/**
 * The URL's query with these filters, the others kept: a filter left out, or at its default,
 * leaves the URL, and the radius goes with the point.
 */
export function writeProposalFilters(
  query: LocationQuery,
  filters: LandProposalSearchFilters,
): LocationQueryRaw {
  const hasPoint = filters.near !== undefined;
  return {
    ...query,
    [KEYS.areaType]: filters.areaType,
    [KEYS.minSurface]: filters.minSurface === undefined ? undefined : String(filters.minSurface),
    [KEYS.near]: filters.near && formatPoint(filters.near),
    [KEYS.radius]:
      hasPoint && filters.radius !== DEFAULT_SEARCH_RADIUS_KM ? String(filters.radius) : undefined,
  };
}

export function hasProposalFilters(filters: LandProposalSearchFilters): boolean {
  return (
    filters.areaType !== undefined || filters.minSurface !== undefined || filters.near !== undefined
  );
}

/** The filters as the proposals' collection takes them. */
export function toApiQuery(filters: LandProposalSearchFilters): {
  areaType?: AreaType;
  'surfaceToShare[gte]'?: string;
  near?: string;
  radius?: number;
} {
  return {
    areaType: filters.areaType,
    'surfaceToShare[gte]':
      filters.minSurface === undefined ? undefined : String(filters.minSurface),
    near: filters.near && formatPoint(filters.near),
    radius: filters.near ? filters.radius : undefined,
  };
}
