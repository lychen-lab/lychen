import { QueryClient, VueQueryPlugin } from '@tanstack/vue-query';
import { createApp, h, type Component } from 'vue';
import { createMemoryHistory, createRouter, RouterView, type RouteRecordRaw } from 'vue-router';
import { configDefault } from '@lychen/vue-i18n/configs/ConfigDefault';
import { createI18n } from '@lychen/vue-i18n/configs/createI18n';

/**
 * Helpers of the views' tests, which run in jsdom (`// @vitest-environment jsdom`): a view is
 * mounted at its route, with the app's i18n and a cache of its own. The API is `fakeApi`.
 */

const Elsewhere = { render: () => null };

/** Mounts a view at `path`. The routes it links to are those of `others`, each an empty page. */
export async function mountView(
  view: Component,
  route: Pick<RouteRecordRaw, 'path' | 'name'>,
  path: string,
  others: string[] = [],
) {
  const router = createRouter({
    history: createMemoryHistory(),
    routes: [
      { ...route, component: view } as RouteRecordRaw,
      ...others.map((name) => ({ name, path: `/${name}/:uuid?`, component: Elsewhere })),
    ],
  });
  await router.push(path);

  const element = document.createElement('div');
  document.body.append(element);
  const queryClient = new QueryClient({
    defaultOptions: { queries: { retry: false, retryDelay: 0 } },
  });
  const app = createApp(() => h(RouterView));
  app.use(router);
  app.use(createI18n({ ...configDefault(), locale: 'fr-FR' }));
  app.use(VueQueryPlugin, { queryClient });
  app.mount(element);

  return {
    element,
    router,
    queryClient,
    unmount() {
      app.unmount();
      element.remove();
    },
  };
}

type Answer = unknown | ((request: Request) => unknown);

/**
 * Stands for the API behind `fetch`: `answers` gives, for a method and a path, the body to answer,
 * a `Response`, or a function (which may be async) giving either. Anything else is a 404. Every
 * request is kept in `requests`, written alike (`PATCH /api/area_proposals/…/submit`).
 */
export function fakeApi(answers: Record<string, Answer>) {
  const requests: string[] = [];
  async function fetch(input: RequestInfo | URL, init?: RequestInit): Promise<Response> {
    const request = new Request(input, init);
    const name = `${request.method} ${new URL(request.url).pathname}`;
    requests.push(name);
    const answer = answers[name];
    const body = typeof answer === 'function' ? await answer(request) : answer;
    if (body instanceof Response) {
      return body;
    }
    return body === undefined ? problem(404) : json(body);
  }
  return { answers, requests, fetch };
}

export function json(body: unknown, status = 200): Response {
  return new Response(JSON.stringify(body), {
    status,
    headers: { 'Content-Type': 'application/ld+json' },
  });
}

export function problem(status: number): Response {
  return new Response(JSON.stringify({ status }), {
    status,
    headers: { 'Content-Type': 'application/problem+json' },
  });
}

/** A promise a test settles itself, to look at the screen meanwhile. */
export function deferred<T>() {
  let resolve!: (value: T) => void;
  const promise = new Promise<T>((settle) => (resolve = settle));
  return { promise, resolve };
}

/** Lets the pending promises and the next renders happen. */
export async function settle(): Promise<void> {
  for (let turn = 0; turn < 5; turn += 1) {
    await new Promise((resolve) => setTimeout(resolve));
  }
}

/** The button of this label, or undefined. */
export function button(root: ParentNode, label: string): HTMLButtonElement | undefined {
  return [...root.querySelectorAll('button')].find(
    (element) => (element.getAttribute('aria-label') ?? element.textContent)?.trim() === label,
  );
}
