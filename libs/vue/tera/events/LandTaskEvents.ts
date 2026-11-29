import type { LandTaskJsonld } from '@lychen/typescript-tera-api-sdk/generated/tera-api';
import type { EventBusKey } from '@vueuse/core';

export const EVENT_landTaskPostSucceeded: EventBusKey<LandTaskJsonld> = Symbol();
export const EVENT_landTaskDeleteSucceeded: EventBusKey<LandTaskJsonld> = Symbol();
export const EVENT_landTaskPatchSucceeded: EventBusKey<LandTaskJsonld> = Symbol();
