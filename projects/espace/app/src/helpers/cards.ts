import type { AreaProposal } from '@lychen/typescript-front-model-business/area/AreaProposal';
import type { PersonName } from '@lychen/typescript-front-model-business/person/PersonName';
import areaPlaceholder from '@/assets/area-placeholder.svg';

/**
 * What a proposal without a photo shows: a neutral illustration, which cannot be mistaken for a
 * photo of the place.
 */
export const AREA_PLACEHOLDER_IMAGE = areaPlaceholder;

/** A proposal's cover: its first photo, or the neutral illustration. */
export function coverImage(proposal: Pick<AreaProposal, 'photos'>): string {
  return proposal.photos?.[0]?.url ?? AREA_PLACEHOLDER_IMAGE;
}

export function fullName(person: PersonName | undefined): string {
  return [person?.firstName, person?.lastName].filter(Boolean).join(' ');
}
