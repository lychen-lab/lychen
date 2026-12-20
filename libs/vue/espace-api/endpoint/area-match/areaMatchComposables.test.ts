import type { MercureMatcher } from '@lychen/vue-api-query/mercure/useMercure';
import { QueryClient, VueQueryPlugin } from '@tanstack/vue-query';
import { beforeEach, describe, expect, it, vi } from 'vitest';
import { createApp, effectScope, toValue } from 'vue';
import { useGetInfiniteAreaMatchMessages } from '../area-match-message/get-area-match-messages';
import { areaRequestKeys } from '../area-request/queryKeys';
import { useAcceptAreaMatch } from './accept-area-match';
import { useAgreeAreaMatch } from './agree-area-match';
import { useGetAreaMatch } from './get-area-match';
import { useGetAreaMatches } from './get-area-matches';
import { areaMatchKeys } from './queryKeys';
import { useRequestAreaMatch } from './request-area-match';
import { useSendAreaMatchMessage } from './send-area-match-message';

const api = vi.hoisted(() => ({
  apiAreaMatchesPost: vi.fn(),
  apiAreaMatchesUuidGet: vi.fn(),
  apiAreaMatchesGetCollection: vi.fn(),
  apiAreaMatchesUuidacceptPatch: vi.fn(),
  apiAreaMatchesUuidagreePatch: vi.fn(),
  apiAreaMatchesUuidmessagesPost: vi.fn(),
  apiAreaMatchMessagesGetCollection: vi.fn(),
}));
vi.mock('../../client/useEspaceApi', () => ({ useEspaceApi: () => ({ api }) }));

// What the composable listens to, and its handler, so that a test can push an update.
const mercure = vi.hoisted(() => ({
  matchers: undefined as unknown,
  onUpdate: undefined as ((update: unknown) => void) | undefined,
}));
vi.mock('../../mercure/useEspaceMercure', () => ({
  useEspaceMercure: (matchers: unknown, onUpdate: (update: unknown) => void) => {
    mercure.matchers = matchers;
    mercure.onUpdate = onUpdate;
  },
}));

const UUID = '0195d0b4-6e4f-7a1c-9d2e-3f4a5b6c7d8e';
const PROPOSAL = '0195d0b4-6e4f-7a1c-9d2e-000000000001';
const REQUEST = '0195d0b4-6e4f-7a1c-9d2e-000000000002';

function match(overrides: Record<string, unknown> = {}) {
  return {
    '@id': `/api/area_matches/${UUID}`,
    '@type': 'AreaMatch',
    uuid: UUID,
    place: 'requested',
    proposalId: PROPOSAL,
    proposalTitle: 'Potager',
    proposalCity: 'Lyon',
    requestId: null,
    introduction: 'Bonjour, je cherche un potager.',
    requesterFirstName: 'Alex',
    ownerFirstName: 'Camille',
    myRole: 'owner',
    unreadMessages: 0,
    lastMessage: null,
    respondBy: '2027-01-03T10:00:00+00:00',
    createdAt: '2026-12-20T10:00:00+00:00',
    ...overrides,
  };
}

function message(id: string, overrides: Record<string, unknown> = {}) {
  return {
    '@id': `/api/area_match_messages/${id}`,
    uuid: id,
    matchId: UUID,
    content: `Message ${id}`,
    authorFirstName: 'Alex',
    mine: false,
    createdAt: '2026-12-20T11:00:00+00:00',
    readAt: null,
    ...overrides,
  };
}

function run<T>(composable: () => T) {
  const queryClient = new QueryClient({ defaultOptions: { queries: { retry: false } } });
  const app = createApp({}).use(VueQueryPlugin, { queryClient });
  const result = app.runWithContext(() => effectScope().run(composable))!;
  return { queryClient, result };
}

beforeEach(() => {
  vi.clearAllMocks();
  mercure.matchers = undefined;
  mercure.onUpdate = undefined;
});

describe('a contact', () => {
  it('is read as the front model, its side and state among the known ones', async () => {
    api.apiAreaMatchesUuidGet.mockResolvedValue({ data: match({ myRole: 'someone' }) });

    const { queryClient } = run(() => useGetAreaMatch(UUID));

    await vi.waitFor(() =>
      expect(queryClient.getQueryData(areaMatchKeys.detail(UUID))).toBeDefined(),
    );
    expect(queryClient.getQueryData(areaMatchKeys.detail(UUID))).toEqual({
      id: UUID,
      state: 'requested',
      proposal: { id: PROPOSAL, title: 'Potager', city: 'Lyon' },
      requestId: undefined,
      introduction: 'Bonjour, je cherche un potager.',
      requester: { firstName: 'Alex', lastName: undefined },
      owner: { firstName: 'Camille', lastName: undefined },
      myRole: undefined,
      unreadMessages: 0,
      lastMessage: undefined,
      lastMessageAt: undefined,
      respondBy: new Date('2027-01-03T10:00:00+00:00'),
      answeredAt: undefined,
      endedAt: undefined,
      createdAt: new Date('2026-12-20T10:00:00+00:00'),
    });
  });

  it('is asked for with the first words, then cached', async () => {
    api.apiAreaMatchesPost.mockResolvedValue({ data: match({ myRole: 'requester' }) });
    const { queryClient, result } = run(() => useRequestAreaMatch());

    await result.mutateAsync({
      proposalId: PROPOSAL,
      introduction: 'Bonjour, je cherche un potager.',
    });

    expect(api.apiAreaMatchesPost).toHaveBeenCalledWith({
      body: { proposal: PROPOSAL, request: null, introduction: 'Bonjour, je cherche un potager.' },
      throwOnError: true,
    });
    expect(queryClient.getQueryData(areaMatchKeys.detail(UUID))).toMatchObject({
      myRole: 'requester',
    });
  });

  it('caches its answer after a transition, and refetches it after a conflict', async () => {
    api.apiAreaMatchesUuidacceptPatch.mockResolvedValueOnce({ data: match({ place: 'accepted' }) });
    const { queryClient, result } = run(() => useAcceptAreaMatch());
    const invalidate = vi.spyOn(queryClient, 'invalidateQueries');

    await result.mutateAsync(UUID);

    expect(queryClient.getQueryData(areaMatchKeys.detail(UUID))).toMatchObject({
      state: 'accepted',
    });
    expect(invalidate).toHaveBeenCalledWith({ queryKey: areaMatchKeys.lists() });

    invalidate.mockClear();
    api.apiAreaMatchesUuidacceptPatch.mockRejectedValueOnce(
      new Error(`/api/area_matches/${UUID}/accept: 409 Conflict`, { cause: { status: 409 } }),
    );
    await expect(result.mutateAsync(UUID)).rejects.toThrow('409');
    expect(invalidate).toHaveBeenCalledWith({ queryKey: areaMatchKeys.detail(UUID), exact: true });
  });

  it('refetches the request it answers once agreed', async () => {
    api.apiAreaMatchesUuidagreePatch.mockResolvedValue({
      data: match({ place: 'agreed', myRole: 'requester', requestId: REQUEST }),
    });
    const { queryClient, result } = run(() => useAgreeAreaMatch());
    const invalidate = vi.spyOn(queryClient, 'invalidateQueries');

    await result.mutateAsync(UUID);

    expect(invalidate).toHaveBeenCalledWith({ queryKey: areaRequestKeys.detail(REQUEST) });
    expect(invalidate).toHaveBeenCalledWith({ queryKey: areaRequestKeys.lists() });
  });

  it('lists the user’s contacts live, on every contact and conversation of theirs', async () => {
    api.apiAreaMatchesGetCollection.mockResolvedValue({
      data: { member: [match()], totalItems: 1 },
    });

    const { queryClient } = run(() => useGetAreaMatches({ role: 'owner' }, { live: true }));

    await vi.waitFor(() =>
      expect(queryClient.getQueryData(areaMatchKeys.list({ role: 'owner' }))).toBeDefined(),
    );
    expect(toValue(mercure.matchers as MercureMatcher[])).toEqual([
      { match: '/api/area_matches/:uuid', matchType: 'urlpattern' },
      { match: '/api/area_matches/:uuid/messages', matchType: 'urlpattern' },
    ]);
    const invalidate = vi.spyOn(queryClient, 'invalidateQueries');
    mercure.onUpdate?.(match({ place: 'accepted', myRole: null }));
    expect(invalidate).toHaveBeenCalledWith({ queryKey: areaMatchKeys.lists() });
  });
});

describe('a conversation', () => {
  it('loads the newest messages first, then older pages', async () => {
    api.apiAreaMatchMessagesGetCollection
      .mockResolvedValueOnce({
        data: { member: [message('b'), message('a')], view: { next: '?page=2' } },
      })
      .mockResolvedValueOnce({ data: { member: [message('0')] } });

    const { result } = run(() => useGetInfiniteAreaMatchMessages(UUID, { live: true }));

    await vi.waitFor(() => expect(result.data.value?.pages).toHaveLength(1));
    expect(api.apiAreaMatchMessagesGetCollection).toHaveBeenCalledWith(
      expect.objectContaining({
        query: { match: UUID, 'order[createdAt]': 'desc', page: 1 },
        throwOnError: true,
      }),
    );
    expect(toValue(mercure.matchers as () => MercureMatcher[])).toEqual([
      { match: `/api/area_matches/${UUID}/messages` },
    ]);

    expect(result.hasNextPage.value).toBe(true);
    await result.fetchNextPage();
    expect(result.data.value?.pages[1]?.member.map(({ id }) => id)).toEqual(['0']);
    expect(result.hasNextPage.value).toBe(false);
  });

  it('gets a message, then refetches the contact, its conversation and the lists', async () => {
    api.apiAreaMatchesUuidmessagesPost.mockResolvedValue({
      data: message('c', { mine: true, content: 'Bonjour !' }),
    });
    const { queryClient, result } = run(() => useSendAreaMatchMessage());
    const invalidate = vi.spyOn(queryClient, 'invalidateQueries');

    const sent = await result.mutateAsync({ matchId: UUID, content: 'Bonjour !' });

    expect(api.apiAreaMatchesUuidmessagesPost).toHaveBeenCalledWith({
      path: { uuid: UUID },
      body: { content: 'Bonjour !' },
      throwOnError: true,
    });
    expect(sent).toMatchObject({ id: 'c', content: 'Bonjour !', mine: true });
    expect(invalidate).toHaveBeenCalledWith({ queryKey: areaMatchKeys.detail(UUID) });
    expect(invalidate).toHaveBeenCalledWith({ queryKey: areaMatchKeys.lists() });
  });
});
