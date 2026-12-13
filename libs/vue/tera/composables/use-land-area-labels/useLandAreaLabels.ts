import {
  useI18nExtended,
  type UseI18nExtendedReturn,
} from '@lychen/vue-i18n/composables/useI18nExtended';

import { TRANSLATION_KEY, messages } from './i18n';

/**
 * The labels of a land area, in the current language: its properties and the names of its
 * kinds. Keys are relative to the land area: `t('property.kind.open_soil.default')`.
 */
export function useLandAreaLabels(): UseI18nExtendedReturn {
  return useI18nExtended({ messages, rootKey: TRANSLATION_KEY, prefixed: true });
}
