import {
  useI18nExtended,
  type UseI18nExtendedReturn,
} from '@lychen/vue-i18n/composables/useI18nExtended';

import { TRANSLATION_KEY, messages } from './i18n';

/**
 * The names of the permissions a land role grants, in the current language, by permission code
 * (LAND_MEMBER_PERMISSION): `t('land_member:land:delete')`.
 */
export function usePermissionLabels(): UseI18nExtendedReturn {
  return useI18nExtended({ messages, rootKey: TRANSLATION_KEY, prefixed: true });
}
