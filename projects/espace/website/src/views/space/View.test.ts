// @vitest-environment jsdom
import { createHead } from '@unhead/vue/client';
import { QueryClient, VueQueryPlugin } from '@tanstack/vue-query';
import { afterEach, describe, expect, it, vi } from 'vitest';
import { createApp, h } from 'vue';
import { createMemoryHistory, createRouter, RouterView } from 'vue-router';
import { configDefault } from '@lychen/vue-i18n/configs/ConfigDefault';
import { createI18n } from '@lychen/vue-i18n/configs/createI18n';
import View from './View.vue';

vi.hoisted(() => vi.stubEnv('VITE_ESPACE_API_URL', 'https://api.test'));

const UUID = '0195d0b4-6e4f-7a1c-9d2e-3f4a5b6c7d8e';
const PROPOSAL = { uuid: UUID, title: 'Potager', description: 'Un grand terrain.', rules: [] };
const GONE = 'Cet espace n’est pas, ou plus, proposé.';
const FAILED = 'Impossible de charger cet espace pour le moment.';

let unmount: (() => void) | undefined;

function answer(body: unknown, status = 200) {
  return new Response(JSON.stringify(body), {
    status,
    headers: { 'Content-Type': 'application/ld+json' },
  });
}

async function settle() {
  for (let turn = 0; turn < 5; turn += 1) {
    await new Promise((resolve) => setTimeout(resolve));
  }
}

async function open(fetch: () => Promise<Response>, path = `/space?id=${UUID}`) {
  vi.stubGlobal('fetch', fetch);
  const router = createRouter({
    history: createMemoryHistory(),
    routes: [
      { name: 'home', path: '/', component: { render: () => null } },
      { name: 'space', path: '/space', component: View },
    ],
  });
  await router.push(path);
  const element = document.createElement('div');
  document.body.append(element);
  const app = createApp(() => h(RouterView));
  app.use(router);
  app.use(createHead());
  app.use(createI18n({ ...configDefault(), locale: 'fr-FR' }));
  app.use(VueQueryPlugin, {
    queryClient: new QueryClient({ defaultOptions: { queries: { retry: false } } }),
  });
  app.mount(element);
  unmount = () => {
    app.unmount();
    element.remove();
  };
  await settle();
  return element;
}

afterEach(() => unmount?.());

describe('the public page of a space', () => {
  it('shows a neutral illustration for want of a photo', async () => {
    const element = await open(() => Promise.resolve(answer({ ...PROPOSAL, photo: null })));

    expect(element.querySelector('img')?.getAttribute('src')).toMatch(/svg/);
  });

  it('says a space is gone when the API does not find it, or the link names none', async () => {
    const element = await open(() => Promise.resolve(answer({ status: 404 }, 404)));
    expect(element.querySelector('[data-state]')?.textContent).toBe(GONE);
    unmount?.();

    const nameless = await open(() => Promise.reject(new Error('Not asked')), '/space');
    expect(nameless.querySelector('[data-state]')?.textContent).toBe(GONE);
  });

  it('does not say so when the API fails, and tries again', async () => {
    const answers = [
      () => Promise.reject(new TypeError('Failed to fetch')),
      () => Promise.resolve(answer({ status: 429 }, 429)),
      () => Promise.resolve(answer(PROPOSAL)),
    ];
    const element = await open(() => answers.shift()!());
    function retry() {
      return element.querySelector<HTMLButtonElement>('[data-retry]');
    }

    for (let failure = 0; failure < 2; failure += 1) {
      expect(element.querySelector('[data-state]')?.textContent).toBe(FAILED);
      retry()?.click();
      await settle();
    }

    expect(element.textContent).toContain('Potager');
    expect(retry()).toBeNull();
  });
});
