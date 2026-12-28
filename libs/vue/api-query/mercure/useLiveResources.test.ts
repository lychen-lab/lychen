import {
  QueryClient,
  VueQueryPlugin,
  focusManager,
  useInfiniteQuery,
  useQuery,
  type QueryKey,
} from '@tanstack/vue-query';
import { afterEach, beforeEach, describe, expect, it, vi } from 'vitest';
import { createApp, effectScope, type EffectScope } from 'vue';
import { createResourceQueryKeys } from '../queryKeys';
import type { MercureMatcher, MercureUpdate } from './useMercure';
import { useLiveResources } from './useLiveResources';

const hub = vi.hoisted(() => ({
  matchers: [] as unknown[],
  push: (_update: unknown): void => {},
}));
vi.mock('./useMercure', () => ({
  useMercure: (_subscribe: unknown, matchers: MercureMatcher[], onUpdate: typeof hub.push) => {
    hub.matchers = matchers;
    hub.push = onUpdate;
  },
}));

const PAGE_SIZE = 2;
const plotKeys = createResourceQueryKeys<{ city?: string }>('api', 'plot');
const seedKeys = createResourceQueryKeys<undefined>('api', 'seed');
const loanKeys = createResourceQueryKeys<undefined>('api', 'loan');

function item(rank: number, changes: Record<string, unknown> = {}, path = 'plots') {
  const uuid = `item-${rank}`;
  return { '@id': `/api/${path}/${uuid}`, uuid, rank, title: `Item ${rank}`, ...changes };
}

/** What the API holds, in its order, and the requests it received since the last look. */
let stored: ReturnType<typeof item>[];
let requests: string[];
/** How long the API takes to answer a list. */
let latency: number;
let scope: EffectScope;
let queryClient: QueryClient;

function takeRequests() {
  const taken = requests;
  requests = [];
  return taken;
}

async function getItem(uuid: string) {
  requests.push(uuid);
  const found = stored.find((other) => other.uuid === uuid);
  if (!found) {
    throw new Error('404');
  }
  return found;
}

async function getPage(page: number) {
  requests.push(`page ${page}`);
  const end = page * PAGE_SIZE;
  // As the API reads it when the request comes in.
  const answer = {
    member: stored.slice(end - PAGE_SIZE, end),
    totalItems: stored.length,
    view: end < stored.length ? { next: `?page=${page + 1}` } : {},
  };
  await new Promise((resolve) => setTimeout(resolve, latency));
  return answer;
}

function run<Result>(composable: () => Result): Result {
  const app = createApp({}).use(VueQueryPlugin, { queryClient });
  return app.runWithContext(() => scope.run(composable))!;
}

function setupItem(uuid: string) {
  return run(() =>
    useQuery({ queryKey: plotKeys.detail(uuid) as QueryKey, queryFn: () => getItem(uuid) }),
  );
}

function setupList(queryKey: QueryKey = plotKeys.list({})) {
  return run(() => useQuery({ queryKey, queryFn: () => getPage(1) }));
}

function setupInfiniteList() {
  return run(() =>
    useInfiniteQuery({
      queryKey: plotKeys.infiniteList({}) as QueryKey,
      initialPageParam: 1,
      getNextPageParam: (last: Awaited<ReturnType<typeof getPage>>, _pages, page: number) =>
        last.view.next ? page + 1 : undefined,
      queryFn: ({ pageParam }) => getPage(pageParam),
    }),
  );
}

/** Lets the requests on their way answer, and Vue Query tell of it. */
async function settle(delay = 10) {
  await vi.advanceTimersByTimeAsync(delay);
}

beforeEach(() => {
  vi.useFakeTimers();
  scope = effectScope();
  queryClient = new QueryClient({ defaultOptions: { queries: { retry: false } } });
  stored = [9, 7, 5, 3].map((rank) => item(rank));
  requests = [];
  latency = 0;
  run(() =>
    useLiveResources(async () => undefined, {
      '/api/plots': { keys: plotKeys, readerFields: ['mine'] },
      '/api/seeds': { keys: seedKeys, hasOtherListFields: true },
      '/api/loan_notes': { keys: loanKeys, refetchedUuid: ({ loan }) => String(loan) },
    }),
  );
});

afterEach(() => {
  scope.stop();
  queryClient.clear();
  focusManager.setFocused(undefined);
  vi.useRealTimers();
});

describe('useLiveResources', () => {
  it('listens to every resource on one connection', () => {
    expect(hub.matchers).toEqual([
      { match: '/api/plots/:uuid', matchType: 'urlpattern' },
      { match: '/api/seeds/:uuid', matchType: 'urlpattern' },
      { match: '/api/loan_notes/:uuid', matchType: 'urlpattern' },
    ]);
  });

  it('changes an item in its Get and in every list, without waiting for the API', async () => {
    const detail = setupItem('item-5');
    const list = setupList();
    const infinite = setupInfiniteList();
    await settle();
    void infinite.fetchNextPage();
    await settle();
    takeRequests();

    latency = 100;
    hub.push(item(5, { title: 'Verger' }));
    hub.push(item(9, { title: 'Potager' }));
    // Not enough for the API to answer.
    await settle();

    expect(detail.data.value?.title).toBe('Verger');
    expect(list.data.value?.member.map(({ title }) => title)).toEqual(['Potager', 'Item 7']);
    expect(
      infinite.data.value?.pages.map(({ member }) => member.map(({ title }) => title)),
    ).toEqual([
      ['Potager', 'Item 7'],
      ['Verger', 'Item 3'],
    ]);

    // Its Get is not asked again: the update was the answer.
    await settle(10 * latency);
    expect(takeRequests()).not.toContain('item-5');
  });

  it('leaves alone what is no list, and what was never read', async () => {
    const countsKey = [...plotKeys.lists(), 'counts'];
    queryClient.setQueryData(countsKey, { open: 3 });
    hub.push(item(9));

    expect(queryClient.getQueryData(countsKey)).toEqual({ open: 3 });
    expect(queryClient.getQueryData(plotKeys.detail('item-9'))).toBeUndefined();
  });

  it('lets the API say what the lists hold, at once', async () => {
    const infinite = setupInfiniteList();
    await settle();
    void infinite.fetchNextPage();
    await settle();
    takeRequests();

    stored = [item(9), item(8), item(7), item(3)];
    hub.push(item(8));
    await settle();
    expect(takeRequests()).toEqual(['page 1', 'page 2']);
    expect(infinite.data.value?.pages.map(({ member }) => member.map(({ rank }) => rank))).toEqual([
      [9, 8],
      [7, 3],
    ]);
  });

  it('refetches once more, however many updates came during a refetch', async () => {
    latency = 100;
    const list = setupList();
    await settle(latency);
    takeRequests();

    hub.push(item(9));
    await settle(latency / 2);
    for (let update = 0; update < 100; update++) {
      hub.push(item(8));
    }
    stored = [item(9), item(8)];
    await settle(10 * latency);

    expect(takeRequests()).toEqual(['page 1', 'page 1']);
    expect(list.data.value?.member.map(({ rank }) => rank)).toEqual([9, 8]);
  });

  it('asks again for a list whose first answer may date from before the update', async () => {
    latency = 100;
    const list = setupList();
    await settle(latency / 2);
    stored = [item(8)];
    hub.push(item(8));
    await settle(10 * latency);

    expect(takeRequests()).toEqual(['page 1', 'page 1']);
    expect(list.data.value?.member.map(({ rank }) => rank)).toEqual([8]);
  });

  it('asks again for the item on screen when an update gives its @id alone', async () => {
    const withdrawn = setupItem('item-5');
    const stillMine = setupItem('item-7');
    await settle();
    takeRequests();

    stored = stored.filter(({ rank }) => rank !== 5).map((other) => ({ ...other, title: 'Mine' }));
    hub.push({ '@id': '/api/plots/item-5' });
    hub.push({ '@id': '/api/plots/item-7' });
    await settle();

    expect(takeRequests()).toEqual(['item-5', 'item-7']);
    expect(withdrawn.isError.value).toBe(true);
    expect(stillMine.data.value?.title).toBe('Mine');
  });

  it('refetches what is read of the item under its key', async () => {
    const workflow = vi.fn(async () => 'graph');
    run(() =>
      useQuery({ queryKey: [...plotKeys.detail('item-5'), 'workflow'], queryFn: workflow }),
    );
    await settle();
    hub.push(item(5));
    await settle();

    expect(workflow).toHaveBeenCalledTimes(2);
  });

  it('never keeps an answer that may date from before the update', async () => {
    const detail = setupItem('item-5');
    await settle();
    const before = stored[2];
    const late = Promise.withResolvers<typeof before>();
    vi.spyOn(stored, 'find').mockReturnValueOnce(late.promise as never);
    void detail.refetch();
    await settle();

    stored = stored.map((other) => (other.rank === 5 ? item(5, { title: 'Verger' }) : other));
    hub.push(item(5, { title: 'Verger' }));
    late.resolve(before);
    await settle();

    expect(detail.data.value?.title).toBe('Verger');
  });

  it('only refetches the lists whose items have other fields than the Get', async () => {
    const list = setupList(seedKeys.list(undefined));
    await settle();
    takeRequests();

    latency = 100;
    hub.push(item(9, { title: 'Tomate' }, 'seeds'));
    await settle();
    expect(list.data.value?.member[0]?.title).toBe('Item 9');

    await settle(latency);
    expect(takeRequests()).toEqual(['page 1']);
  });

  it('keeps from the cache the fields that depend on who reads the item', async () => {
    stored = stored.map((other) => ({ ...other, mine: other.rank === 9 }));
    const detail = setupItem('item-9');
    const list = setupList();
    await settle();

    latency = 100;
    hub.push(item(9, { title: 'Potager' }));
    hub.push(item(7, { title: 'Verger' }));
    await settle();

    expect(detail.data.value).toMatchObject({ title: 'Potager', mine: true });
    expect(list.data.value?.member).toMatchObject([
      { title: 'Potager', mine: true },
      { title: 'Verger', mine: false },
    ]);
  });

  it('refetches the item an update tells of, when it cannot be applied', async () => {
    run(() =>
      useQuery({
        queryKey: loanKeys.detail('item-5') as QueryKey,
        queryFn: () => getItem('item-5'),
      }),
    );
    const list = setupList(loanKeys.list(undefined));
    await settle();
    takeRequests();

    latency = 100;
    hub.push({ '@id': '/api/loan_notes/item-9', uuid: 'item-9', loan: 'item-5', title: 'Note' });
    await settle(latency);

    expect(takeRequests()).toEqual(['item-5', 'page 1']);
    expect(list.data.value?.member[0]?.title).toBe('Item 9');
  });

  it('refetches nothing while hidden, but once looked at again', async () => {
    // Without a window, the plugin does not have it follow the focus.
    queryClient.mount();
    setupList();
    await settle();
    takeRequests();

    focusManager.setFocused(false);
    hub.push(item(8));
    await settle();
    expect(takeRequests()).toEqual([]);

    focusManager.setFocused(true);
    await settle();
    expect(takeRequests()).toEqual(['page 1']);
    queryClient.unmount();
  });

  it('asks nothing for a screen that was left', async () => {
    const layout = scope;
    scope = effectScope();
    setupList();
    setupInfiniteList();
    setupItem('item-5');
    await settle();
    scope.stop();
    scope = layout;
    takeRequests();

    hub.push(item(5));
    hub.push({ '@id': '/api/plots/item-5' });
    await settle();
    expect(takeRequests()).toEqual([]);

    setupList();
    await settle();
    expect(takeRequests()).toEqual(['page 1']);
  });

  it('ignores a resource it does not follow', async () => {
    setupList();
    await settle();
    takeRequests();

    hub.push({ '@id': '/api/others/item-9' } satisfies MercureUpdate);
    await settle();
    expect(takeRequests()).toEqual([]);
  });
});
