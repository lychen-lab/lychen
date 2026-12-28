import { QueryClient, VueQueryPlugin } from '@tanstack/vue-query';
import { beforeEach, describe, expect, it, vi } from 'vitest';
import { createApp, effectScope } from 'vue';
import { useGetPublicAreaProposal } from './get-public-area-proposal';
import { useGetPublicAreaProposals } from './get-public-area-proposals';
import { publicAreaProposalKeys } from './queryKeys';

const api = vi.hoisted(() => ({
  apiPublicareaProposalsGetCollection: vi.fn(),
  apiPublicareaProposalsUuidGet: vi.fn(),
}));
const authenticated = vi.hoisted(() => vi.fn());
vi.mock('../../client/useEspaceApi', () => ({
  usePublicEspaceApi: () => ({ api }),
  useEspaceApi: authenticated,
}));

const UUID = '0195d0b4-6e4f-7a1c-9d2e-3f4a5b6c7d8e';
const PROPOSAL = {
  '@id': `/api/public/area_proposals/${UUID}`,
  '@type': 'PublicAreaProposal',
  uuid: UUID,
  title: 'Potager',
  description: 'Un grand terrain.',
  surfaceToShare: 120,
  city: 'Lyon',
  postalCode: '69001',
  latitude: 45.77,
  longitude: 4.83,
  areaType: 'orchard',
  sunExposure: 'shade',
  waterAccess: true,
  rules: ['Pas de feu.'],
  availableFrom: '2027-03-01',
  activities: ['vegetable_garden'],
  createdAt: '2026-12-01T10:00:00+00:00',
  photo: { uuid: 'p1', url: 'https://storage.test/p1.jpg' },
};

function run<T>(composable: () => T) {
  const queryClient = new QueryClient({ defaultOptions: { queries: { retry: false } } });
  const app = createApp({}).use(VueQueryPlugin, { queryClient });
  const result = app.runWithContext(() => effectScope().run(composable))!;
  return { queryClient, result };
}

beforeEach(() => {
  vi.clearAllMocks();
});

describe('the public reads', () => {
  it('give a page of published proposals, each with its first photo, without a token', async () => {
    const page = { member: [PROPOSAL, { ...PROPOSAL, uuid: 'b', photo: null }], totalItems: 2 };
    api.apiPublicareaProposalsGetCollection.mockResolvedValue({ data: page });

    const { queryClient } = run(() => useGetPublicAreaProposals({ city: 'Lyon' }));

    await vi.waitFor(() =>
      expect(queryClient.getQueryData(publicAreaProposalKeys.list({ city: 'Lyon' }))).toBeDefined(),
    );
    expect(api.apiPublicareaProposalsGetCollection).toHaveBeenCalledWith(
      expect.objectContaining({ query: { city: 'Lyon' }, throwOnError: true }),
    );
    expect(authenticated).not.toHaveBeenCalled();
    expect(queryClient.getQueryData(publicAreaProposalKeys.list({ city: 'Lyon' }))).toEqual(page);
  });

  it('give one published proposal, once there is a uuid', async () => {
    api.apiPublicareaProposalsUuidGet.mockResolvedValue({ data: PROPOSAL });

    const { queryClient } = run(() => useGetPublicAreaProposal(UUID));

    await vi.waitFor(() =>
      expect(queryClient.getQueryData(publicAreaProposalKeys.detail(UUID))).toBeDefined(),
    );
    expect(api.apiPublicareaProposalsUuidGet).toHaveBeenCalledWith(
      expect.objectContaining({ path: { uuid: UUID } }),
    );
    expect(queryClient.getQueryData(publicAreaProposalKeys.detail(UUID))).toEqual(PROPOSAL);

    run(() => useGetPublicAreaProposal(undefined));
    expect(api.apiPublicareaProposalsUuidGet).toHaveBeenCalledOnce();
  });
});
