import {
  useI18nExtended,
  type UseI18nExtendedReturn,
} from '@lychen/vue-i18n/composables/useI18nExtended';

import { TRANSLATION_KEY, messages } from './i18n';

/**
 * The labels of a land member invitation, in the current language: its properties, the names of
 * its states and the messages of its actions. Keys are relative to the invitation:
 * `t('property.state.pending')`.
 */
export function useLandMemberInvitationLabels(): UseI18nExtendedReturn {
  return useI18nExtended({ messages, rootKey: TRANSLATION_KEY, prefixed: true });
}
