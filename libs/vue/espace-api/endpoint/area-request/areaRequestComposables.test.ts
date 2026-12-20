import { QueryClient, VueQueryPlugin } from '@tanstack/vue-query';
import { readApiStatus } from '@lychen/typescript-api-client/readApiStatus';
import { beforeEach, describe, expect, it, vi } from 'vitest';
import { createApp, effectScope } from 'vue';
import { useArchiveAreaRequest } from './archive-area-request';
import { useGetAreaRequestStateCounts } from './get-area-request-state-counts';
import { areaRequestKeys } from './queryKeys';
import { useSubmitAreaRequest } from './submit-area-request';
import { useUpdateAreaRequest } from './update-area-request';

const api = vi.hoisted(() => ({
  apiAreaRequestsUuidsubmitPatch: vi.fn(),
  apiAreaRequestsUuidarchivePatch: vi.fn(),
  apiAreaRequestsUuidPatch: vi.fn(),
  apiAreaRequestsplaceCountsGet: vi.fn(),
}));
vi.mock('../../client/useEspaceApi', () => ({ useEspaceApi: () => ({ api }) }));

const UUID = '0195d0b4-6e4f-7a1c-9d2e-3f4a5b6c7d8e';

function request(overrides: Record<string, unknown> = {}) {
  return {
    '@id': `/api/area_requests/${UUID}`,
    '@type': 'AreaRequest',
    uuid: UUID,
    title: 'Un coin de potager',
    description: 'Pour des tomates.',
    place: 'draft',
    activities: [],
    ...overrides,
  };
}

function conflict() {
  return new Error(`/api/area_requests/${UUID}/submit: 409 Conflict`, {
    cause: { status: 409, detail: 'The transition "submit" is not enabled.' },
  });
}

function run<T>(composable: () => T) {
  const queryClient = new QueryClient({ defaultOptions: { queries: { retry: false } } });
  const app = createApp({}).use(VueQueryPlugin, { queryClient });
  const result = app.runWithContext(() => effectScope().run(composable))!;
  return { queryClient, result };
}

beforeEach(() => {
  vi.clearAllMocks();
});

describe('a request transition’s default upkeep', () => {
  it('refetches the request and every list, the counts by state included', async () => {
    api.apiAreaRequestsUuidsubmitPatch.mockResolvedValue({
      data: request({ place: 'pending_validation' }),
    });
    const { queryClient, result } = run(() => useSubmitAreaRequest());
    const invalidate = vi.spyOn(queryClient, 'invalidateQueries');

    const submitted = await result.mutateAsync(UUID);

    expect(api.apiAreaRequestsUuidsubmitPatch).toHaveBeenCalledWith({
      path: { uuid: UUID },
      throwOnError: true,
    });
    expect(submitted.state).toBe('pending_validation');
    expect(invalidate).toHaveBeenCalledWith({ queryKey: areaRequestKeys.detail(UUID) });
    // `lists()` holds the infinite lists and the state counts: one call reaches them all.
    expect(invalidate).toHaveBeenCalledWith({ queryKey: areaRequestKeys.lists() });
    expect(areaRequestKeys.stateCounts({ mine: true }).slice(0, 3)).toEqual(
      areaRequestKeys.lists(),
    );
  });

  it('archives the request', async () => {
    api.apiAreaRequestsUuidarchivePatch.mockResolvedValue({
      data: request({ place: 'archived', archivedAt: '2026-12-20T10:00:00+00:00' }),
    });
    const { result } = run(() => useArchiveAreaRequest());

    const archived = await result.mutateAsync(UUID);

    expect(archived.state).toBe('archived');
    expect(archived.archivedAt).toEqual(new Date('2026-12-20T10:00:00+00:00'));
  });

  it('refetches the request after a 409, and still gives the caller the error to read', async () => {
    api.apiAreaRequestsUuidsubmitPatch.mockRejectedValue(conflict());
    const { queryClient, result } = run(() => useSubmitAreaRequest());
    const invalidate = vi.spyOn(queryClient, 'invalidateQueries');

    const error = await result.mutateAsync(UUID).catch((reason: unknown) => reason);

    expect(readApiStatus(error)).toBe(409);
    expect(invalidate).toHaveBeenCalledWith({ queryKey: areaRequestKeys.detail(UUID) });
  });

  it('refetches an edited request that is no longer a draft (409)', async () => {
    api.apiAreaRequestsUuidPatch.mockRejectedValue(conflict());
    const { queryClient, result } = run(() => useUpdateAreaRequest());
    const invalidate = vi.spyOn(queryClient, 'invalidateQueries');

    await result.mutateAsync({ id: UUID, input: { title: 'Autre' } }).catch(() => undefined);

    expect(invalidate).toHaveBeenCalledWith({ queryKey: areaRequestKeys.detail(UUID) });
  });
});

describe('useGetAreaRequestStateCounts', () => {
  it('asks for the counts under the filters, and keeps them under the lists', async () => {
    api.apiAreaRequestsplaceCountsGet.mockResolvedValue({
      data: { counts: { draft: 1 }, total: 1 },
    });
    const { queryClient, result } = run(() => useGetAreaRequestStateCounts({ mine: true }));

    await vi.waitFor(() => expect(result.data.value).toBeDefined());

    expect(api.apiAreaRequestsplaceCountsGet).toHaveBeenCalledWith({
      query: { mine: true },
      throwOnError: true,
    });
    expect(result.data.value?.byState.draft).toBe(1);
    expect(queryClient.getQueryData(areaRequestKeys.stateCounts({ mine: true }))).toBeDefined();
  });
});
