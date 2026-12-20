import type {
  Compensation,
  SoilType,
  SunExposure,
} from '@lychen/typescript-front-model-business/area/AreaProposal';
import type { AreaType } from '@lychen/typescript-front-model-business/area/AreaType';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import { TRANSLATION_KEY, messages } from './i18n';

export interface UseAreaProposalLabels {
  /** "Jardin"… An empty string for a kind this front does not know (undefined). */
  areaTypeLabel: (type?: AreaType) => string;
  /** "Mi-ombre"… An empty string for a value this front does not know (undefined). */
  sunExposureLabel: (exposure?: SunExposure) => string;
  /** "Limoneux"… An empty string for a value this front does not know (undefined). */
  soilTypeLabel: (soil?: SoilType) => string;
  /** "Partage de la récolte"… An empty string for a value this front does not know (undefined). */
  compensationLabel: (compensation?: Compensation) => string;
}

/**
 * The names of a proposal's codes, in the current language. The mappers give `undefined` for a
 * value the front does not know yet (a newer API), and so does a label here: a screen then shows
 * nothing rather than a raw key.
 */
export function useAreaProposalLabels(): UseAreaProposalLabels {
  const { t } = useI18nExtended({ messages, rootKey: TRANSLATION_KEY, prefixed: true });

  return {
    areaTypeLabel: (type) => (type ? t(`area_type.${type}`) : ''),
    sunExposureLabel: (exposure) => (exposure ? t(`sun_exposure.${exposure}`) : ''),
    soilTypeLabel: (soil) => (soil ? t(`soil_type.${soil}`) : ''),
    compensationLabel: (compensation) => (compensation ? t(`compensation.${compensation}`) : ''),
  };
}
