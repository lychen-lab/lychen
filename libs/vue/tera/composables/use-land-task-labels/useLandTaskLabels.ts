import {
  useI18nExtended,
  type UseI18nExtendedReturn,
} from '@lychen/vue-i18n/composables/useI18nExtended';

import { TRANSLATION_KEY, messages } from './i18n';

/**
 * The labels of a land task, in the current language: its properties, the names of its states
 * and the messages of its actions. Keys are relative to the land task:
 * `t('property.state.to_be_done')`.
 */
export function useLandTaskLabels(): UseI18nExtendedReturn {
  return useI18nExtended({ messages, rootKey: TRANSLATION_KEY, prefixed: true });
}
