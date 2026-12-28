/** The API's rules on a proposal's photos: how many, how heavy. */
export const AREA_PROPOSAL_PHOTO_LIMITS = {
  count: 10,
  /** In bytes: 5 MiB. */
  size: 5 * 1024 * 1024,
} as const;
