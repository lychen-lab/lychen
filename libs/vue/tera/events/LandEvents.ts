import type { LandJsonld } from '@lychen/typescript-tera-api-sdk/generated/tera-api';
import type { EventBusKey } from '@vueuse/core';

export const landPostSucceededEvent: EventBusKey<LandJsonld> = Symbol('land-post-succeeded');
export const landDeleteSucceededEvent: EventBusKey<LandJsonld> = Symbol('land-delete-succeeded');
export const landPatchSucceededEvent: EventBusKey<LandJsonld> = Symbol('land-patch-succeeded');
