import { QueryClient, VueQueryPlugin } from '@tanstack/vue-query';
import { beforeEach, describe, expect, it, vi } from 'vitest';
import { createApp, effectScope } from 'vue';
import { useMushroomLogTimeline } from './useMushroomLogTimeline';

const api = vi.hoisted(() => ({
  apiMushroomLogsUuidGet: vi.fn(),
  apiInoculationsUuidGet: vi.fn(),
  apiJournalEntriesGetCollection: vi.fn(),
  apiHarvestsGetCollection: vi.fn(),
}));
vi.mock('../../client/useMykoApi', () => ({ useMykoApi: () => ({ api }) }));

const log = {
  uuid: 'log',
  label: 'B-012',
  zone: 'zone',
  totalHarvestedGrams: 850,
  harvestCount: 1,
};
const inoculation = {
  uuid: 'ino',
  mushroomLog: 'log',
  strain: 'strain',
  inoculatedAt: '2026-03-12',
  method: 'dowels',
};
const soaking = {
  uuid: 'soak',
  mushroomLog: 'log',
  occurredAt: '2026-05-02T09:30:00Z',
  kind: 'soaking',
};
const harvest = {
  uuid: 'harvest',
  mushroomLog: 'log',
  harvestedAt: '2026-05-20',
  weightGrams: 850,
};

function setup() {
  const app = createApp({}).use(VueQueryPlugin, {
    queryClient: new QueryClient({ defaultOptions: { queries: { retry: false } } }),
  });

  return app.runWithContext(() => effectScope().run(() => useMushroomLogTimeline('log')))!;
}

beforeEach(() => {
  vi.clearAllMocks();
  api.apiMushroomLogsUuidGet.mockResolvedValue({
    data: { ...log, inoculation: 'ino', strain: 'strain' },
  });
  api.apiInoculationsUuidGet.mockResolvedValue({ data: inoculation });
  api.apiJournalEntriesGetCollection.mockResolvedValue({ data: { member: [soaking] } });
  api.apiHarvestsGetCollection.mockResolvedValue({ data: { member: [harvest] } });
});

describe('useMushroomLogTimeline', () => {
  it("merges the log's inoculation, whole journal and harvests, the most recent first", async () => {
    const { data } = setup();

    const timeline = await vi.waitUntil(() => data.value);

    expect(timeline.map(({ key }) => key)).toEqual([
      'harvest:harvest',
      'journal_entry:soak',
      'inoculation:ino',
    ]);
    expect(api.apiInoculationsUuidGet).toHaveBeenCalledWith(
      expect.objectContaining({ path: { uuid: 'ino' } }),
    );
    for (const list of [api.apiJournalEntriesGetCollection, api.apiHarvestsGetCollection]) {
      expect(list).toHaveBeenCalledWith(
        expect.objectContaining({ query: { mushroomLog: 'log', pagination: false } }),
      );
    }
  });

  it('asks for no inoculation when the log has none', async () => {
    api.apiMushroomLogsUuidGet.mockResolvedValue({ data: log });
    const { data } = setup();

    const timeline = await vi.waitUntil(() => data.value);

    expect(timeline.map(({ key }) => key)).toEqual(['harvest:harvest', 'journal_entry:soak']);
    expect(api.apiInoculationsUuidGet).not.toHaveBeenCalled();
  });

  it('says so when a part of it cannot be loaded', async () => {
    api.apiHarvestsGetCollection.mockRejectedValue(new Error('500'));
    const { data, isError } = setup();

    await vi.waitUntil(() => isError.value);

    expect(data.value).toBeUndefined();
  });
});
