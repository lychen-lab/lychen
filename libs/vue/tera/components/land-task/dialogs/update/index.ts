import type { Land } from '@lychen/typescript-front-model-business/land/Land';
import type { WithRequired } from '@lychen/typescript-front-model-business/WithRequired';
import type { InjectionKey, Ref } from 'vue';

export const INJECTKEY_DIALOG_LAND_TASK_UPDATE_LAND = Symbol() as InjectionKey<
  Ref<WithRequired<Land, 'name'> | undefined> | undefined
>;
