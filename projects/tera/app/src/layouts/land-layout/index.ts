import type { InjectionKey, Ref } from 'vue';

/** What the pages of a land need of it. */
interface LayoutLand {
  uuid: string;
  name?: string | null;
  altitude?: number | null;
  surface?: number | null;
}

/** What they need of the user's membership of it. */
interface LayoutLandMember {
  uuid: string;
  owner?: boolean | null;
  permissions?: string[] | null;
}

export const INJECTION_KEY_LAND: InjectionKey<Ref<LayoutLand | undefined>> = Symbol();

export const INJECTION_KEY_LAND_MEMBER: InjectionKey<Ref<LayoutLandMember | undefined>> = Symbol();

export { default as LandLayout } from './LandLayout.vue';
