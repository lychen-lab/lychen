import type { PersonName } from '@lychen/typescript-front-model-business/person/PersonName';
import areaPlaceholder from '@/assets/area-placeholder.svg';

/**
 * The API has no media yet: every proposal gets the same neutral illustration, which
 * cannot be mistaken for a photo of the place.
 */
export const AREA_PLACEHOLDER_IMAGE = areaPlaceholder;

export function fullName(person: PersonName | undefined): string {
  return [person?.firstName, person?.lastName].filter(Boolean).join(' ');
}
