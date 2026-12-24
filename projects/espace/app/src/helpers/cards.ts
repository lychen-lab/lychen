import areaPlaceholder from '@/assets/area-placeholder.svg';

/**
 * The API has no media yet: every proposal gets the same neutral illustration, which
 * cannot be mistaken for a photo of the place.
 */
export const AREA_PLACEHOLDER_IMAGE = areaPlaceholder;

export function fullName(firstName?: string | null, lastName?: string | null): string {
  return [firstName, lastName].filter(Boolean).join(' ');
}
