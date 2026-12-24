import type { MercureUpdate } from '@lychen/vue-api-query/mercure/useMercure';
import { QueryClient, VueQueryPlugin } from '@tanstack/vue-query';
import { afterEach, beforeEach, describe, expect, it, vi } from 'vitest';
import { createApp, effectScope, ref, type EffectScope } from 'vue';
import { listRules } from './liveList';
import { useGetAreaProposals } from './useGetAreaProposals';
import { useGetInfiniteAreaProposals } from './useGetInfiniteAreaProposals';

const mocks = vi.hoisted(() => ({
  apiAreaProposalsGetCollection: vi.fn(),
  push: (_update: unknown): void => {},
}));
vi.mock('../../../client/useEspaceApi', () => ({ useEspaceApi: () => ({ api: mocks }) }));
vi.mock('../../../mercure/useEspaceMercure', () => ({
  useEspaceMercure: (_matchers: unknown, onUpdate: typeof mocks.push) => {
    mocks.push = onUpdate;
  },
}));

const PAGE_SIZE = 2;
const NEWEST_FIRST = {
  place: 'published',
  'order[createdAt]': 'desc',
  itemsPerPage: PAGE_SIZE,
} as const;

/** A proposal created on that day of the month, as the API and the hub give it. */
function proposal(day: number, changes: Record<string, unknown> = {}): MercureUpdate {
  const uuid = `p-${day}`;
  return {
    '@id': `/api/area_proposals/${uuid}`,
    '@type': 'AreaProposal',
    uuid,
    title: `Terrain ${day}`,
    description: '',
    city: 'Lyon',
    place: 'published',
    activities: ['garden'],
    createdAt: `2026-12-${String(day).padStart(2, '0')}T08:00:00+00:00`,
    ...changes,
  };
}

/** What the API lists, from the newest to the oldest. */
let listed: MercureUpdate[];
let scope: EffectScope;

function answer({ query: { page = 1 } }: { query: { page?: number } }) {
  const end = page * PAGE_SIZE;
  return Promise.resolve({
    data: {
      member: listed.slice(end - PAGE_SIZE, end),
      totalItems: listed.length,
      view: {
        ...(page > 1 ? { previous: `?page=${page - 1}` } : {}),
        ...(end < listed.length ? { next: `?page=${page + 1}` } : {}),
      },
    },
  });
}

function setup<Result>(composable: () => Result): Result {
  const app = createApp({}).use(VueQueryPlugin, { queryClient: new QueryClient() });
  return app.runWithContext(() => scope.run(composable))!;
}

function settle() {
  return new Promise((resolve) => setTimeout(resolve, 10));
}

/** The pages asked to the API since the last call. */
function requestedPages(): number[] {
  const pages = mocks.apiAreaProposalsGetCollection.mock.calls.map(
    ([{ query }]) => query.page ?? 1,
  );
  mocks.apiAreaProposalsGetCollection.mockClear();
  return pages;
}

beforeEach(() => {
  scope = effectScope();
  listed = [20, 18, 16, 14, 12, 10].map((day) => proposal(day));
  mocks.apiAreaProposalsGetCollection.mockReset().mockImplementation(answer);
});
afterEach(() => scope.stop());

describe('useGetAreaProposals, live', () => {
  async function setupPage(page = 1) {
    const query = setup(() => useGetAreaProposals({ ...NEWEST_FIRST, page }, { live: true }));
    await settle();
    requestedPages();
    return { uuids: () => query.data.value?.member.map(({ uuid }) => uuid), query };
  }

  it('changes a proposal in place, without a request', async () => {
    const { query } = await setupPage();
    mocks.push(proposal(18, { title: 'Verger' }));
    await settle();

    expect(query.data.value?.member[1]?.title).toBe('Verger');
    expect(requestedPages()).toEqual([]);
  });

  it('drops a proposal deleted or withdrawn', async () => {
    const { uuids, query } = await setupPage();
    mocks.push({ '@id': '/api/area_proposals/p-20' });
    mocks.push(proposal(18, { place: 'archived' }));
    await settle();

    expect(uuids()).toEqual([]);
    expect(query.data.value?.totalItems).toBe(4);
    expect(requestedPages()).toEqual([]);
  });

  it('adds a proposal at its place, and keeps the size of the page', async () => {
    const { uuids } = await setupPage();
    mocks.push(proposal(19));
    await settle();

    expect(uuids()).toEqual(['p-20', 'p-19']);
    expect(requestedPages()).toEqual([]);
  });

  it('leaves alone a proposal of another page', async () => {
    const { uuids } = await setupPage(2);
    mocks.push(proposal(24));
    mocks.push(proposal(11));
    await settle();

    expect(uuids()).toEqual(['p-16', 'p-14']);
    expect(requestedPages()).toEqual([]);
  });

  it('keeps an update received while the page is being fetched', async () => {
    const { query } = await setupPage();
    const refetched = query.refetch();
    mocks.push(proposal(20, { title: 'Verger' }));
    await refetched;
    await settle();

    expect(query.data.value?.member[0]?.title).toBe('Verger');
    expect(requestedPages()).toEqual([1]);
  });
});

describe('useGetInfiniteAreaProposals, live', () => {
  async function setupPages() {
    const filters = ref<NonNullable<Parameters<typeof listRules>[0]>>({ ...NEWEST_FIRST });
    const query = setup(() => useGetInfiniteAreaProposals(filters, { live: true }));
    await settle();
    await query.fetchNextPage();
    await settle();
    requestedPages();
    return {
      filters,
      query,
      uuids: () => query.data.value?.pages.flatMap(({ member }) => member.map(({ uuid }) => uuid)),
    };
  }

  it('changes, adds and drops proposals in the loaded pages, without a request', async () => {
    const { uuids, query } = await setupPages();
    mocks.push(proposal(14, { title: 'Verger' }));
    mocks.push(proposal(22));
    mocks.push(proposal(17));
    mocks.push(proposal(20, { place: 'archived' }));
    mocks.push(proposal(11));
    await settle();

    expect(uuids()).toEqual(['p-22', 'p-18', 'p-17', 'p-16', 'p-14']);
    expect(query.data.value?.pages[1]?.member.at(-1)?.title).toBe('Verger');
    expect(query.data.value?.pages.at(-1)?.totalItems).toBe(7);
    expect(requestedPages()).toEqual([]);
  });

  it('loads the next page alone while no proposal joined or left', async () => {
    const { query } = await setupPages();
    mocks.push(proposal(14, { title: 'Verger' }));
    await query.fetchNextPage();

    expect(requestedPages()).toEqual([3]);
  });

  it('skips no proposal after a deletion', async () => {
    const { uuids, query } = await setupPages();
    listed = listed.filter((other) => other.uuid !== 'p-18');
    mocks.push({ '@id': '/api/area_proposals/p-18' });
    // The sentinel of an infinite scroll may ask twice.
    await Promise.all([query.fetchNextPage(), query.fetchNextPage()]);
    await settle();

    expect(uuids()).toEqual(['p-20', 'p-16', 'p-14', 'p-12', 'p-10']);
    expect(requestedPages()).toEqual([1, 2, 3]);
  });

  it('repeats no proposal after a creation', async () => {
    const { uuids, query } = await setupPages();
    listed = [proposal(22), ...listed];
    mocks.push(proposal(22));
    await query.fetchNextPage();
    await settle();

    expect(uuids()).toEqual(['p-22', 'p-20', 'p-18', 'p-16', 'p-14', 'p-12']);
  });

  it('follows the filters', async () => {
    const { filters, uuids } = await setupPages();
    listed = [];
    filters.value = { ...NEWEST_FIRST, city: 'nantes' };
    await settle();
    mocks.push(proposal(21));
    mocks.push(proposal(23, { city: 'Nantes' }));
    await settle();

    expect(uuids()).toEqual(['p-23']);
  });
});

describe('listRules', () => {
  function matches(
    filters: Parameters<typeof listRules>[0],
    changes: Record<string, unknown> = {},
  ) {
    return listRules(filters).matches?.(
      proposal(1, changes) as unknown as Parameters<
        NonNullable<ReturnType<typeof listRules>['matches']>
      >[0],
    );
  }

  it('evaluates the filters of the list', () => {
    expect(matches({ place: 'published', city: 'lYo', activity: 'garden' })).toBe(true);
    expect(matches({ place: 'draft' })).toBe(false);
    expect(matches({ city: 'Nantes' })).toBe(false);
    expect(matches({ city: 'Nantes' }, { city: undefined })).toBe(false);
    expect(matches({ activity: 'orchard' })).toBe(false);
  });

  it('does not decide for the API what it cannot know', () => {
    expect(matches({ mine: true })).toBeUndefined();
    expect(matches({ 'activity[]': ['garden'] })).toBeUndefined();
    // Someone else's draft, which the API hides.
    expect(matches({ place: 'draft' }, { place: 'draft' })).toBeUndefined();
  });

  it('has no order without the filter that sets it', () => {
    expect(listRules({}).compare).toBeUndefined();
  });
});
