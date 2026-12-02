import type { Page, Route } from '@playwright/test';

type Item = Record<string, unknown>;

const FUNGUS_SPECIES: Item[] = [
  { uuid: 'fungus-shiitake', code: 'shiitake', scientificName: 'Lentinula edodes' },
];
const WOOD_SPECIES: Item[] = [{ uuid: 'wood-oak', code: 'oak', scientificName: 'Quercus' }];

/**
 * The Myko API, in memory, for the main journey only: the app runs with the fake login, which
 * sends no token, and the real API rejects a request without one. Its answers have the shapes of
 * the SDK (`libs/typescript/myko-api-sdk`); its only rules are the ones the journey goes
 * through: an inoculation starts the log's incubation, the first harvest its fruiting, and the
 * statistics add the harvests up by strain.
 */
export async function routeFakeApi(page: Page): Promise<void> {
  const store: Record<string, Item[]> = {
    zones: [],
    strains: [],
    mushroom_logs: [],
    inoculations: [],
    journal_entries: [],
    harvests: [],
  };

  await page.route(
    (url) => url.pathname.startsWith('/api/'),
    (route) => answer(route, store),
  );
}

async function answer(route: Route, store: Record<string, Item[]>): Promise<void> {
  const request = route.request();
  const url = new URL(request.url());
  const [resource = '', uuid] = url.pathname.slice('/api/'.length).split('/');

  if (resource === 'fungus_species') {
    return json(route, collection(FUNGUS_SPECIES));
  }
  if (resource === 'wood_species') {
    return json(route, collection(WOOD_SPECIES));
  }
  if (resource === 'harvest_stats') {
    return json(route, collection(harvestStatsByStrain(store)));
  }

  const items = store[resource];
  if (!items) {
    return json(route, { status: 404 }, 404);
  }

  if (request.method() === 'POST') {
    const now = new Date().toISOString();
    const item: Item = { ...request.postDataJSON(), uuid: crypto.randomUUID(), createdAt: now };
    items.push(item);
    created(resource, item, store);
    return json(route, item, 201);
  }
  if (request.method() !== 'GET') {
    return json(route, { status: 405 }, 405);
  }

  if (uuid) {
    const item = items.find((candidate) => candidate.uuid === uuid);
    return item ? json(route, item) : json(route, { status: 404 }, 404);
  }

  // A filter the items have (`mushroomLog`, `zone`…) keeps the matching ones; the others
  // (pagination, order) change nothing here.
  const filters = [...url.searchParams].filter(([key]) => items.some((item) => key in item));
  return json(
    route,
    collection(items.filter((item) => filters.every(([key, value]) => item[key] === value))),
  );
}

/** What the API does on its own when an item is created. */
function created(resource: string, item: Item, store: Record<string, Item[]>): void {
  if (resource === 'mushroom_logs') {
    Object.assign(item, { state: 'prepared', totalHarvestedGrams: 0, harvestCount: 0 });
  }
  const log = store.mushroom_logs?.find((candidate) => candidate.uuid === item.mushroomLog);
  if (!log) {
    return;
  }
  if (resource === 'inoculations') {
    Object.assign(log, { inoculation: item.uuid, strain: item.strain });
    changeState(log, 'incubating', store);
  }
  if (resource === 'harvests') {
    log.totalHarvestedGrams = Number(log.totalHarvestedGrams) + Number(item.weightGrams);
    log.harvestCount = Number(log.harvestCount) + 1;
    if (log.state === 'incubating') {
      changeState(log, 'fruiting', store);
    }
  }
}

function changeState(log: Item, state: string, store: Record<string, Item[]>): void {
  store.journal_entries?.push({
    uuid: crypto.randomUUID(),
    mushroomLog: log.uuid,
    kind: 'state_change',
    text: `${log.state} → ${state}`,
    occurredAt: new Date().toISOString(),
  });
  log.state = state;
}

/** The statistics' default grouping, the only one the journey shows. */
function harvestStatsByStrain(store: Record<string, Item[]>): Item[] {
  const groups = (store.strains ?? []).map((strain) => {
    const harvests = (store.harvests ?? []).filter((harvest) =>
      store.mushroom_logs?.some(
        (log) => log.uuid === harvest.mushroomLog && log.strain === strain.uuid,
      ),
    );
    return {
      key: strain.uuid,
      label: strain.name,
      totalGrams: harvests.reduce((total, harvest) => total + Number(harvest.weightGrams), 0),
      harvestCount: harvests.length,
    };
  });
  return groups.filter((group) => group.harvestCount > 0);
}

function collection(member: Item[]): Item {
  return { member, totalItems: member.length };
}

function json(route: Route, body: Item, status = 200): Promise<void> {
  return route.fulfill({ status, contentType: 'application/ld+json', json: body });
}
