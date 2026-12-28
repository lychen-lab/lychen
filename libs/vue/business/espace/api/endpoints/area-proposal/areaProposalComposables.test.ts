import { QueryClient, VueQueryPlugin } from '@tanstack/vue-query';
import { readApiStatus } from '@lychen/typescript-api-client/readApiStatus';
import { beforeEach, describe, expect, it, vi } from 'vitest';
import { createApp, effectScope } from 'vue';
import { useEspaceLiveUpdates } from '../../mercure/useEspaceLiveUpdates';
import { useGetAreaProposal } from './get-area-proposal';
import { areaProposalKeys } from './queryKeys';
import { useRejectAreaProposal } from './reject-area-proposal';
import { useSubmitAreaProposal } from './submit-area-proposal';

const api = vi.hoisted(() => ({
  apiAreaProposalsUuidGet: vi.fn(),
  apiAreaProposalsUuidsubmitPatch: vi.fn(),
  apiAreaProposalsUuidrejectPatch: vi.fn(),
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

function proposal(overrides: Record<string, unknown> = {}) {
  return {
    '@id': `/api/area_proposals/${UUID}`,
    '@type': 'AreaProposal',
    uuid: UUID,
    title: 'Potager',
    description: 'Un grand terrain.',
    place: 'draft',
    activities: [],
    ...overrides,
  };
}

function conflict() {
  return new Error(`/api/area_proposals/${UUID}/submit: 409 Conflict`, {
    cause: { status: 409, detail: 'The transition "submit" is not enabled.' },
  });
}

function run<T>(composable: () => T) {
  const queryClient = new QueryClient({ defaultOptions: { queries: { retry: false } } });
  const app = createApp({}).use(VueQueryPlugin, { queryClient });
  const result = app.runWithContext(() => effectScope().run(composable))!;
  return { queryClient, result };
}

/** Lets the pending promises settle. */
function settle(): Promise<void> {
  return new Promise((resolve) => setTimeout(resolve));
}

beforeEach(() => {
  vi.clearAllMocks();
  mercure.onUpdate = undefined;
});

describe('a transition’s default upkeep', () => {
  it('refetches the proposal and every list, the counts by state included', async () => {
    api.apiAreaProposalsUuidsubmitPatch.mockResolvedValue({
      data: proposal({ place: 'verification' }),
    });
    const { queryClient, result } = run(() => useSubmitAreaProposal());
    const invalidate = vi.spyOn(queryClient, 'invalidateQueries');

    const submitted = await result.mutateAsync(UUID);

    expect(api.apiAreaProposalsUuidsubmitPatch).toHaveBeenCalledWith({
      path: { uuid: UUID },
      throwOnError: true,
    });
    expect(submitted.place).toBe('verification');
    expect(invalidate).toHaveBeenCalledWith({ queryKey: areaProposalKeys.detail(UUID) });
    // `lists()` holds the infinite lists and the state counts: one call reaches them all.
    expect(invalidate).toHaveBeenCalledWith({ queryKey: areaProposalKeys.lists() });
    expect(areaProposalKeys.stateCounts({ mine: true }).slice(0, 3)).toEqual(
      areaProposalKeys.lists(),
    );
  });

  it('refetches the proposal after a 409, and still gives the caller the error to read', async () => {
    api.apiAreaProposalsUuidsubmitPatch.mockRejectedValue(conflict());
    const { queryClient, result } = run(() => useSubmitAreaProposal());
    const invalidate = vi.spyOn(queryClient, 'invalidateQueries');

    const error = await result.mutateAsync(UUID).catch((reason: unknown) => reason);

    expect(readApiStatus(error)).toBe(409);
    expect(invalidate).toHaveBeenCalledWith({ queryKey: areaProposalKeys.detail(UUID) });
  });

  it('sends moderation’s reason with a rejection', async () => {
    api.apiAreaProposalsUuidrejectPatch.mockResolvedValue({
      data: proposal({ rejectionReason: 'Ajoutez la surface.' }),
    });
    const { result } = run(() => useRejectAreaProposal());

    const rejected = await result.mutateAsync({
      uuid: UUID,
      body: { rejectionReason: 'Ajoutez la surface.' },
    });

    expect(api.apiAreaProposalsUuidrejectPatch).toHaveBeenCalledWith({
      path: { uuid: UUID },
      body: { rejectionReason: 'Ajoutez la surface.' },
      throwOnError: true,
    });
    expect(rejected.rejectionReason).toBe('Ajoutez la surface.');
  });
});

describe('a live proposal', () => {
  it('takes a pushed update as it is, and keeps whose it is, without asking the API again', async () => {
    api.apiAreaProposalsUuidGet.mockResolvedValue({
      data: proposal({ place: 'verification', mine: true }),
    });
    const { result: query } = run(() => {
      useEspaceLiveUpdates();
      return useGetAreaProposal(UUID);
    });
    await settle();
    expect(api.apiAreaProposalsUuidGet).toHaveBeenCalledTimes(1);

    // An update never says whose it is: it reaches everyone.
    mercure.onUpdate?.(proposal({ place: 'published', title: 'Potager publié' }));
    await settle();

    expect(query.data.value).toMatchObject({
      place: 'published',
      title: 'Potager publié',
      mine: true,
    });
    expect(api.apiAreaProposalsUuidGet).toHaveBeenCalledTimes(1);
  });

  it('reads a proposal sent back to draft again, for the rejection reason no update carries', async () => {
    api.apiAreaProposalsUuidGet.mockResolvedValueOnce({
      data: proposal({ place: 'verification' }),
    });
    const { result: query } = run(() => {
      useEspaceLiveUpdates();
      return useGetAreaProposal(UUID);
    });
    await settle();
    expect(query.data.value?.place).toBe('verification');

    api.apiAreaProposalsUuidGet.mockResolvedValueOnce({
      data: proposal({ rejectionReason: 'Ajoutez la surface.' }),
    });
    // The API pushes the `@id` alone of a proposal that is not published.
    mercure.onUpdate?.({ '@id': `/api/area_proposals/${UUID}` });
    await settle();

    expect(api.apiAreaProposalsUuidGet).toHaveBeenCalledTimes(2);
    expect(query.data.value).toMatchObject({
      place: 'draft',
      rejectionReason: 'Ajoutez la surface.',
    });
  });
});
