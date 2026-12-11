import { beforeEach, describe, expect, it, vi } from 'vitest';
import type { RouteLocationNormalized } from 'vue-router';
import { MODERATOR_ROLE, requireModerator } from './useModerator';

const auth = vi.hoisted(() => ({ startup: vi.fn(), roles: [] as string[] }));
vi.mock('@lychen/vue-zitadel/ZitadelAuth', () => ({
  default: { oidcAuth: { startup: auth.startup } },
}));
vi.mock('@lychen/vue-zitadel/hasRole', () => ({
  hasRole: (role: string) => auth.roles.includes(role),
}));

function enter() {
  const guard = requireModerator('home');
  const route = {} as RouteLocationNormalized;
  return (guard as (to: RouteLocationNormalized, from: RouteLocationNormalized) => unknown)(
    route,
    route,
  );
}

beforeEach(() => {
  auth.roles = [];
  auth.startup.mockReset().mockResolvedValue(true);
});

describe('requireModerator', () => {
  it('lets a moderator in', async () => {
    auth.roles = [MODERATOR_ROLE];
    await expect(enter()).resolves.toBe(true);
  });

  it('sends anyone else to the redirect', async () => {
    auth.roles = ['ROLE_OTHER'];
    await expect(enter()).resolves.toEqual({ name: 'home', replace: true });
  });

  it('reads the role only once the user is loaded from storage', async () => {
    const { promise, resolve } = Promise.withResolvers<boolean>();
    auth.startup.mockReturnValue(promise);
    const entering = enter();

    auth.roles = [MODERATOR_ROLE];
    resolve(true);

    await expect(entering).resolves.toBe(true);
  });
});
