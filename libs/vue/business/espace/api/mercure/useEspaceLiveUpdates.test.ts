import type { MercureUpdate } from '@lychen/vue-api-query/mercure/useMercure';
import { QueryClient, VueQueryPlugin } from '@tanstack/vue-query';
import { afterEach, expect, it, vi } from 'vitest';
import { createApp, effectScope } from 'vue';
import {
  useGetAreaProposal,
  useGetEachAreaProposal,
} from '../endpoints/area-proposal/get-area-proposal';
import {
  useGetAreaProposals,
  useGetInfiniteAreaProposals,
} from '../endpoints/area-proposal/get-area-proposals';
import { useEspaceLiveUpdates } from './useEspaceLiveUpdates';

const mocks = vi.hoisted(() => ({
  api: { apiAreaProposalsUuidGet: vi.fn(), apiAreaProposalsGetCollection: vi.fn() },
  push: (_update: unknown): void => {},
}));
vi.mock('../client/useEspaceApi', () => ({ useEspaceApi: () => ({ api: mocks.api }) }));
vi.mock('@lychen/vue-api-query/mercure/useMercure', () => ({
  useMercure: (_subscribe: unknown, _matchers: unknown, onUpdate: typeof mocks.push) => {
    mocks.push = onUpdate;
  },
}));

const scope = effectScope();
afterEach(() => scope.stop());

const UUID = '0198c7a2-5b1e-7c3d-9f00-1a2b3c4d5e6f';

function proposal(title: string): MercureUpdate {
  return { '@id': `/api/area_proposals/${UUID}`, uuid: UUID, title, place: 'published' };
}

it('brings a change to every read of a proposal, whichever composable made it', async () => {
  const before = proposal('Terrain');
  mocks.api.apiAreaProposalsUuidGet.mockResolvedValue({ data: before });
  mocks.api.apiAreaProposalsGetCollection.mockResolvedValue({
    data: { member: [before], totalItems: 1 },
  });

  const app = createApp({}).use(VueQueryPlugin, { queryClient: new QueryClient() });
  const titles = app.runWithContext(() =>
    scope.run(() => {
      useEspaceLiveUpdates();
      const { data: one } = useGetAreaProposal(UUID);
      const each = useGetEachAreaProposal([UUID]);
      const { data: page } = useGetAreaProposals({ place: 'published' });
      const { data: pages } = useGetInfiniteAreaProposals({ city: 'Lyon' });
      return () => [
        one.value?.title,
        each.value[0]?.data?.title,
        page.value?.member[0]?.title,
        pages.value?.pages[0]?.member[0]?.title,
      ];
    }),
  )!;
  await vi.waitFor(() => expect(titles()).toEqual(Array(4).fill('Terrain')));
  vi.clearAllMocks();

  // The lists ask the API too, which does not answer here: what they show is the update.
  mocks.api.apiAreaProposalsGetCollection.mockReturnValue(new Promise(() => {}));
  mocks.push(proposal('Verger'));

  await vi.waitFor(() => expect(titles()).toEqual(Array(4).fill('Verger')));
  expect(mocks.api.apiAreaProposalsUuidGet).not.toHaveBeenCalled();
  await vi.waitFor(() => expect(mocks.api.apiAreaProposalsGetCollection).toHaveBeenCalledTimes(2));
});
