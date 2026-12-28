import type { ObjectValues } from '@lychen/typescript-utils/transformers/ObjectValues';

/** What the statistics of the harvests are grouped by (`projects/myko/CLAUDE.md`, "API conventions"). */
export const HARVEST_STAT_GROUP_BY = {
  MushroomLog: 'mushroomLog',
  Strain: 'strain',
  FungusSpecies: 'fungusSpecies',
  WoodSpecies: 'woodSpecies',
  Zone: 'zone',
  Month: 'month',
} as const;

export type HarvestStatGroupBy = ObjectValues<typeof HARVEST_STAT_GROUP_BY>;
