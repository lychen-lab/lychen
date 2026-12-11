import { type ObjectValues } from '@lychen/typescript-utils/transformers/ObjectValues';

/**
 * Every application of Lychen, those that have their projects/<alias> and those still planned.
 * The catalog owns them: a domain library that needs its alias reads it from here
 * (typescript-myko's APP_ALIAS), never the reverse.
 */
export const APPLICATION_ALIAS = {
  Espace: 'espace',
  Kiro: 'kiro',
  Humu: 'humu',
  Novi: 'novi',
  Vara: 'vara',
  Meli: 'meli',
  Kolo: 'kolo',
  Tera: 'tera',
  Myko: 'myko',
  Robust: 'robust',
} as const;

export type ApplicationAlias = ObjectValues<typeof APPLICATION_ALIAS>;
