import {
  useI18nExtended,
  type UseI18nExtendedReturn,
} from '@lychen/vue-i18n/composables/useI18nExtended';

import { TRANSLATION_KEY, messages } from './i18n';

/**
 * The labels of a land member, in the current language: its properties and the messages of its
 * actions. Keys are relative to the land member: `t('action.leave.success.message')`.
 */
export function useLandMemberLabels(): UseI18nExtendedReturn {
  return useI18nExtended({ messages, rootKey: TRANSLATION_KEY, prefixed: true });
}
