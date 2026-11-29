import type { LandRoleJsonld } from '@lychen/typescript-tera-api-sdk/generated/tera-api';
import type { EventBusKey } from '@vueuse/core';

export const landRolePostSucceededEvent: EventBusKey<LandRoleJsonld> = Symbol(
  'land-role-post-succeeded',
);
export const landRoleDeleteSucceededEvent: EventBusKey<LandRoleJsonld> = Symbol(
  'land-role-delete-succeeded',
);
export const landRolePatchSucceededEvent: EventBusKey<LandRoleJsonld> = Symbol(
  'land-role-patch-succeeded',
);
