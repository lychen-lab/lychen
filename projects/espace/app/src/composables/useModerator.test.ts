import { beforeEach, describe, expect, it } from 'vitest';
import { createApp, ref } from 'vue';
import type { RouteLocationNormalized } from 'vue-router';
import type { ZitadelAuth } from '@lychen/vue-zitadel/createZitadelAuth';
import { ZITADEL_AUTH_KEY } from '@lychen/vue-zitadel/useZitadelAuth';
import { MODERATOR_ROLE, requireModerator, useIsModerator } from './useModerator';

const roles = ref<string[]>([]);
const auth = { hasRole: (role: string) => roles.value.includes(role) } as ZitadelAuth;

function enter(guard = requireModerator(auth, 'home')) {
  const route = {} as RouteLocationNormalized;
  return (guard as (to: RouteLocationNormalized, from: RouteLocationNormalized) => unknown)(
    route,
    route,
  );
}

beforeEach(() => {
  roles.value = [];
});

describe('requireModerator', () => {
  it('lets a moderator in', () => {
    roles.value = [MODERATOR_ROLE];
    expect(enter()).toBe(true);
  });

  it('sends anyone else to the redirect', () => {
    roles.value = ['ROLE_OTHER'];
    expect(enter()).toEqual({ name: 'home', replace: true });
  });

  it('reads the role as the screen is entered, not as the routes are created', () => {
    const guard = requireModerator(auth, 'home');

    roles.value = [MODERATOR_ROLE];

    expect(enter(guard)).toBe(true);
  });
});

describe('useIsModerator', () => {
  it('follows the role of the user of the auth main.ts provides', () => {
    const app = createApp({});
    app.provide(ZITADEL_AUTH_KEY, auth);
    const isModerator = app.runWithContext(() => useIsModerator());
    expect(isModerator.value).toBe(false);

    roles.value = [MODERATOR_ROLE];

    expect(isModerator.value).toBe(true);
  });
});
