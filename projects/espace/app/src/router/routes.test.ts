import { describe, expect, it, vi } from 'vitest';
import { createMemoryHistory, createRouter } from 'vue-router';
import type { ZitadelAuth } from '@lychen/vue-zitadel/createZitadelAuth';
import { MODERATOR_ROLE } from '@/composables/useModerator';
import { createRoutes } from './routes';

// The screens are not under test, only who enters them.
const { Empty } = vi.hoisted(() => ({ Empty: { default: { render: () => null } } }));
vi.mock('@/layouts/main/LayoutMain.vue', () => Empty);
vi.mock('@/views/home/View.vue', () => Empty);
vi.mock('@/views/moderation/View.vue', () => Empty);
vi.mock('@/views/moderation-listing/View.vue', () => Empty);

/** Opens the app at `path`, in the order of main.ts: the user is only loaded by `startup`. */
async function open(path: string, storedRoles: string[]) {
  let roles: string[] = [];
  const auth = {
    protectedRouteMeta: {},
    hasRole: (role: string) => roles.includes(role),
    startup: async () => {
      roles = storedRoles;
    },
  } as unknown as ZitadelAuth;

  const router = createRouter({ history: createMemoryHistory(), routes: createRoutes(auth) });
  await auth.startup(router);
  await router.push(path);
  return router.currentRoute.value.name;
}

describe.each([
  ['/moderation', 'moderation'],
  ['/moderation/requests/0193b7c2-0000-7000-8000-000000000001', 'moderation-listing'],
])('the app opened at %s', (path, name) => {
  it('shows the screen to a moderator', async () => {
    expect(await open(path, [MODERATOR_ROLE])).toBe(name);
  });

  it('sends anyone else to the home screen', async () => {
    expect(await open(path, ['ROLE_OTHER'])).toBe('home');
  });
});
