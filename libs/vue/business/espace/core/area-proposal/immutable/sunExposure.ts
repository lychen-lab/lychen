import type { ObjectValues } from '@lychen/typescript-utils/transformers/ObjectValues';

/** How much sun the space gets. */
export const SUN_EXPOSURE = {
  FullSun: 'full_sun',
  PartialShade: 'partial_shade',
  Shade: 'shade',
} as const;

export type SunExposure = ObjectValues<typeof SUN_EXPOSURE>;
