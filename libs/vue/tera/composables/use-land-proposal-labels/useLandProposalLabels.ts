import {
  useI18nExtended,
  type UseI18nExtendedReturn,
} from '@lychen/vue-i18n/composables/useI18nExtended';

import { TRANSLATION_KEY, messages } from './i18n';

/**
 * The labels of a land proposal, in the current language: its properties and the names of its
 * interaction modes and sharing conditions: `t('property.sharing_conditions.options.gardening')`.
 */
export function useLandProposalLabels(): UseI18nExtendedReturn {
  return useI18nExtended({ messages, rootKey: TRANSLATION_KEY, prefixed: true });
}
