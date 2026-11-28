import { createMemoryHistory, createRouter } from 'vue-router';
import { afterEach, beforeEach, describe, expect, it, vi } from 'vitest';

import { ROUTE_NAME } from '@/router/routeNames';

import { createFakeAuth } from './createFakeAuth';

const STORAGE_KEY = 'myko-fake-auth-user';

function memoryStorage(): Storage {
  const items = new Map<string, string>();
  return {
    get length() {
      return items.size;
    },
    clear: () => items.clear(),
    getItem: (key) => items.get(key) ?? null,
    key: (index) => [...items.keys()][index] ?? null,
    removeItem: (key) => void items.delete(key),
    setItem: (key, value) => void items.set(key, value),
  };
}

describe('createFakeAuth', () => {
  beforeEach(() => {
    vi.stubGlobal('localStorage', memoryStorage());
  });

  afterEach(() => {
    vi.unstubAllGlobals();
  });

  it('signs a fake user in and out', async () => {
    const auth = createFakeAuth();
    expect(auth.isAuthenticated.value).toBe(false);

    await auth.signIn();
    expect(auth.userName.value).toBe('Dev Myko');
    expect(auth.getAccessToken()).toBeUndefined();

    await auth.signOut();
    expect(auth.isAuthenticated.value).toBe(false);
  });

  it('restores the session after a reload, until it signs out', async () => {
    await createFakeAuth().signIn();
    expect(createFakeAuth().isAuthenticated.value).toBe(true);

    await createFakeAuth().signOut();
    expect(localStorage.getItem(STORAGE_KEY)).toBeNull();
    expect(createFakeAuth().isAuthenticated.value).toBe(false);
  });

  it('still works for the page when the storage is unavailable', async () => {
    vi.stubGlobal('localStorage', {
      getItem: () => {
        throw new Error('denied');
      },
      setItem: () => {
        throw new Error('denied');
      },
      removeItem: () => {
        throw new Error('denied');
      },
    });
    const auth = createFakeAuth();

    await auth.signIn();
    expect(auth.isAuthenticated.value).toBe(true);
    await auth.signOut();
    expect(auth.isAuthenticated.value).toBe(false);
  });

  it('guards the routes it marks with the sign-in screen, until a fake user signs in', async () => {
    const Empty = { render: () => null };
    const auth = createFakeAuth();
    const router = createRouter({
      history: createMemoryHistory(),
      routes: [
        { path: '/', component: Empty, meta: auth.protectedRouteMeta, name: ROUTE_NAME.Home },
        { path: '/sign-in', component: Empty, name: ROUTE_NAME.SignIn },
      ],
    });
    await auth.startup(router);

    await router.push('/');
    expect(router.currentRoute.value.name).toBe(ROUTE_NAME.SignIn);

    await auth.signIn();
    await router.push('/');
    expect(router.currentRoute.value.name).toBe(ROUTE_NAME.Home);
  });

  it('goes to the sign-in screen on signing out', async () => {
    const Empty = { render: () => null };
    const auth = createFakeAuth();
    const router = createRouter({
      history: createMemoryHistory(),
      routes: [
        { path: '/', component: Empty, meta: auth.protectedRouteMeta, name: ROUTE_NAME.Home },
        { path: '/sign-in', component: Empty, name: ROUTE_NAME.SignIn },
      ],
    });
    await auth.startup(router);
    await auth.signIn();
    await router.push('/');

    await auth.signOut();

    expect(router.currentRoute.value.name).toBe(ROUTE_NAME.SignIn);
  });
});
