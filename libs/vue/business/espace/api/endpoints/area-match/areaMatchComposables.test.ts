import { QueryClient, VueQueryPlugin } from '@tanstack/vue-query';
import { beforeEach, describe, expect, it, vi } from 'vitest';
import { createApp, effectScope } from 'vue';
import { useEspaceLiveUpdates } from '../../mercure/useEspaceLiveUpdates';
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

// The live handler the app's layout registers, so that a test can push an update to it.
const mercure = vi.hoisted(() => ({
  onUpdate: undefined as ((update: unknown) => void) | undefined,
}));
vi.mock('@lychen/vue-api-query/mercure/useMercure', () => ({
  useMercure: (_subscribe: unknown, _matchers: unknown, onUpdate: (update: unknown) => void) => {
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

function message(uuid: string, overrides: Record<string, unknown> = {}) {
  return {
    '@id': `/api/area_match_messages/${uuid}`,
    uuid,
    matchId: UUID,
    content: `Message ${uuid}`,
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
  mercure.onUpdate = undefined;
});

describe('a contact', () => {
  it('is read as the API gives it', async () => {
    api.apiAreaMatchesUuidGet.mockResolvedValue({ data: match() });

    const { queryClient } = run(() => useGetAreaMatch(UUID));

    await vi.waitFor(() =>
      expect(queryClient.getQueryData(areaMatchKeys.detail(UUID))).toBeDefined(),
    );
    expect(queryClient.getQueryData(areaMatchKeys.detail(UUID))).toEqual(match());
  });

  it('is asked for with the first words, then cached', async () => {
    api.apiAreaMatchesPost.mockResolvedValue({ data: match({ myRole: 'requester' }) });
    const { queryClient, result } = run(() => useRequestAreaMatch());

    await result.mutateAsync({
      proposal: PROPOSAL,
      introduction: 'Bonjour, je cherche un potager.',
    });

    expect(api.apiAreaMatchesPost).toHaveBeenCalledWith({
      body: { proposal: PROPOSAL, introduction: 'Bonjour, je cherche un potager.' },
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
      place: 'accepted',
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

  it('is read again, as the lists are, when a party changes it', async () => {
    api.apiAreaMatchesUuidGet.mockResolvedValue({ data: match({ unreadMessages: 1 }) });
    api.apiAreaMatchesGetCollection.mockResolvedValue({
      data: { member: [match()], totalItems: 1 },
    });
    const { result } = run(() => {
      useEspaceLiveUpdates();
      return { contact: useGetAreaMatch(UUID), contacts: useGetAreaMatches({ role: 'owner' }) };
    });
    await vi.waitFor(() => expect(result.contacts.data.value).toBeDefined());
    await vi.waitFor(() => expect(result.contact.data.value).toBeDefined());

    // The API does not answer yet: the update alone must not take the user's side away.
    api.apiAreaMatchesUuidGet.mockReturnValue(new Promise(() => {}));
    api.apiAreaMatchesGetCollection.mockReturnValue(new Promise(() => {}));
    const { myRole: _myRole, unreadMessages: _unread, ...update } = match({ place: 'accepted' });
    mercure.onUpdate?.(update);

    await vi.waitFor(() => expect(api.apiAreaMatchesUuidGet).toHaveBeenCalledTimes(2));
    await vi.waitFor(() => expect(api.apiAreaMatchesGetCollection).toHaveBeenCalledTimes(2));
    expect(result.contact.data.value).toMatchObject({ myRole: 'owner', unreadMessages: 1 });
    expect(result.contacts.data.value?.member[0]).toMatchObject({ myRole: 'owner' });
  });
});

describe('a conversation', () => {
  it('loads the newest messages first, then older pages', async () => {
    api.apiAreaMatchMessagesGetCollection
      .mockResolvedValueOnce({
        data: { member: [message('b'), message('a')], view: { next: '?page=2' } },
      })
      .mockResolvedValueOnce({ data: { member: [message('0')] } });

    const { result } = run(() => useGetInfiniteAreaMatchMessages(UUID));

    await vi.waitFor(() => expect(result.data.value?.pages).toHaveLength(1));
    expect(api.apiAreaMatchMessagesGetCollection).toHaveBeenCalledWith(
      expect.objectContaining({
        query: { match: UUID, 'order[createdAt]': 'desc', page: 1 },
        throwOnError: true,
      }),
    );

    expect(result.hasNextPage.value).toBe(true);
    await result.fetchNextPage();
    expect(result.data.value?.pages[1]?.member.map(({ uuid }) => uuid)).toEqual(['0']);
    expect(result.hasNextPage.value).toBe(false);
  });

  it('is read again, with its contact and the lists, when a party writes', async () => {
    api.apiAreaMatchesUuidGet.mockResolvedValue({ data: match() });
    api.apiAreaMatchesGetCollection.mockResolvedValue({
      data: { member: [match()], totalItems: 1 },
    });
    api.apiAreaMatchMessagesGetCollection.mockResolvedValueOnce({ data: { member: [] } });
    const { result } = run(() => {
      useEspaceLiveUpdates();
      return {
        contact: useGetAreaMatch(UUID),
        contacts: useGetAreaMatches(),
        messages: useGetInfiniteAreaMatchMessages(UUID),
      };
    });
    await vi.waitFor(() => expect(result.contact.data.value).toBeDefined());
    await vi.waitFor(() => expect(result.contacts.data.value).toBeDefined());
    await vi.waitFor(() => expect(result.messages.data.value).toBeDefined());

    api.apiAreaMatchMessagesGetCollection.mockResolvedValue({ data: { member: [message('a')] } });
    api.apiAreaMatchesUuidGet.mockResolvedValue({ data: match({ unreadMessages: 1 }) });
    const { mine: _mine, ...update } = message('a');
    mercure.onUpdate?.(update);

    await vi.waitFor(() =>
      expect(result.messages.data.value?.pages[0]?.member).toEqual([message('a')]),
    );
    await vi.waitFor(() => expect(result.contact.data.value?.unreadMessages).toBe(1));
    expect(api.apiAreaMatchesGetCollection).toHaveBeenCalledTimes(2);
  });

  it('gets a message, then refetches the contact, its conversation and the lists', async () => {
    api.apiAreaMatchesUuidmessagesPost.mockResolvedValue({
      data: message('c', { mine: true, content: 'Bonjour !' }),
    });
    const { queryClient, result } = run(() => useSendAreaMatchMessage());
    const invalidate = vi.spyOn(queryClient, 'invalidateQueries');

    const sent = await result.mutateAsync({ matchUuid: UUID, body: { content: 'Bonjour !' } });

    expect(api.apiAreaMatchesUuidmessagesPost).toHaveBeenCalledWith({
      path: { uuid: UUID },
      body: { content: 'Bonjour !' },
      throwOnError: true,
    });
    expect(sent).toMatchObject({ uuid: 'c', content: 'Bonjour !', mine: true });
    expect(invalidate).toHaveBeenCalledWith({ queryKey: areaMatchKeys.detail(UUID) });
    expect(invalidate).toHaveBeenCalledWith({ queryKey: areaMatchKeys.lists() });
  });
});
