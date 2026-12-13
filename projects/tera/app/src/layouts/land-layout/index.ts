import type { Land } from '@lychen/typescript-front-model-business/land/Land';
import type { LandMember } from '@lychen/typescript-front-model-business/land/LandMember';
import type { WithRequired } from '@lychen/typescript-front-model-business/WithRequired';
import type { InjectionKey, Ref } from 'vue';

export const INJECTION_KEY_LAND: InjectionKey<Ref<WithRequired<Land, 'id' | 'name'> | undefined>> =
  Symbol();

export const INJECTION_KEY_LAND_MEMBER: InjectionKey<
  Ref<WithRequired<LandMember, 'id' | 'owner' | 'permissions'> | undefined>
> = Symbol();

export { default as LandLayout } from './LandLayout.vue';
