import { oneOf } from '@lychen/typescript-utils/transformers/oneOf';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import { AREA_TYPE } from '../immutable/areaType';
import { COMPENSATION } from '../immutable/compensation';
import { SOIL_TYPE } from '../immutable/soilType';
import { SUN_EXPOSURE } from '../immutable/sunExposure';
import { TRANSLATION_KEY, messages } from '.';

export interface UseAreaProposalLabels {
  /** "Jardin"… An empty string for a kind this front does not know. */
  areaTypeLabel: (type?: string | null) => string;
  /** "Mi-ombre"… An empty string for a value this front does not know. */
  sunExposureLabel: (exposure?: string | null) => string;
  /** "Limoneux"… An empty string for a value this front does not know. */
  soilTypeLabel: (soil?: string | null) => string;
  /** "Partage de la récolte"… An empty string for a value this front does not know. */
  compensationLabel: (compensation?: string | null) => string;
}

/**
 * The names of a proposal's codes, in the current language. A code the front does not know yet (a
 * newer API) has an empty one: a screen then shows nothing rather than a raw key.
 */
export function useAreaProposalLabels(): UseAreaProposalLabels {
  const { t } = useI18nExtended({ messages, rootKey: TRANSLATION_KEY, prefixed: true });

  function label(family: string, constants: Readonly<Record<string, string>>) {
    return (code?: string | null) => {
      const known = oneOf(constants, code);
      return known ? t(`${family}.${known}`) : '';
    };
  }

  return {
    areaTypeLabel: label('area_type', AREA_TYPE),
    sunExposureLabel: label('sun_exposure', SUN_EXPOSURE),
    soilTypeLabel: label('soil_type', SOIL_TYPE),
    compensationLabel: label('compensation', COMPENSATION),
  };
}
