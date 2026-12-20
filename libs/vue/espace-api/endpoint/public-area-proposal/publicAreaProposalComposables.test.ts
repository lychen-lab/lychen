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

const ID = '0195d0b4-6e4f-7a1c-9d2e-3f4a5b6c7d8e';
const PROPOSAL = {
  '@id': `/api/public/area_proposals/${ID}`,
  '@type': 'PublicAreaProposal',
  uuid: ID,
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
  photo: { id: 'p1', url: 'https://storage.test/p1.jpg' },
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
    api.apiPublicareaProposalsGetCollection.mockResolvedValue({
      data: { member: [PROPOSAL, { ...PROPOSAL, uuid: 'b', photo: null }], totalItems: 2 },
    });

    const { queryClient } = run(() => useGetPublicAreaProposals({ city: 'Lyon' }));

    await vi.waitFor(() =>
      expect(queryClient.getQueryData(publicAreaProposalKeys.list({ city: 'Lyon' }))).toBeDefined(),
    );
    expect(api.apiPublicareaProposalsGetCollection).toHaveBeenCalledWith(
      expect.objectContaining({ query: { city: 'Lyon' }, throwOnError: true }),
    );
    expect(authenticated).not.toHaveBeenCalled();
    expect(queryClient.getQueryData(publicAreaProposalKeys.list({ city: 'Lyon' }))).toEqual({
      member: [
        {
          id: ID,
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
          state: 'published',
          activityCodes: ['vegetable_garden'],
          photos: [{ id: 'p1', url: 'https://storage.test/p1.jpg', state: 'ready' }],
          createdAt: new Date('2026-12-01T10:00:00+00:00'),
        },
        expect.objectContaining({ id: 'b', photos: [] }),
      ],
      totalItems: 2,
    });
  });

  it('give one published proposal, once there is an id', async () => {
    api.apiPublicareaProposalsUuidGet.mockResolvedValue({ data: PROPOSAL });

    const { queryClient } = run(() => useGetPublicAreaProposal(ID));

    await vi.waitFor(() =>
      expect(queryClient.getQueryData(publicAreaProposalKeys.detail(ID))).toBeDefined(),
    );
    expect(api.apiPublicareaProposalsUuidGet).toHaveBeenCalledWith(
      expect.objectContaining({ path: { uuid: ID } }),
    );
    expect(queryClient.getQueryData(publicAreaProposalKeys.detail(ID))).toEqual(
      expect.objectContaining({ id: ID, state: 'published' }),
    );

    run(() => useGetPublicAreaProposal(undefined));
    expect(api.apiPublicareaProposalsUuidGet).toHaveBeenCalledOnce();
  });
});
