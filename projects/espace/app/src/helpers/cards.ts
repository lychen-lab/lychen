import areaPlaceholder from '@lychen/vue-business-espace-core/area-proposal/assets/area-placeholder.svg';

/**
 * What a proposal without a photo shows: a neutral illustration, which cannot be mistaken for a
 * photo of the place.
 */
export const AREA_PLACEHOLDER_IMAGE = areaPlaceholder;

/** A proposal's cover: its first photo, or the neutral illustration. */
export function coverImage(proposal: { photos?: { url?: string | null }[] | null }): string {
  return proposal.photos?.[0]?.url ?? AREA_PLACEHOLDER_IMAGE;
}

export function fullName(firstName?: string | null, lastName?: string | null): string {
  return [firstName, lastName].filter(Boolean).join(' ');
}
