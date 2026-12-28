// @vitest-environment jsdom
import { afterEach, beforeEach, describe, expect, it, vi } from 'vitest';
import { button, fakeApi, mountView, settle } from '@/testing/mountView';
import View from './View.vue';

vi.hoisted(() => vi.stubEnv('VITE_ESPACE_API_URL', 'https://api.test'));

const LYON = { coords: { latitude: 45.767_634, longitude: 4.834_312 } };
const LILLE = '50.64,3.06';

let mounted: Awaited<ReturnType<typeof mountView>>;
/** What the browser calls once it knows, or not, where the person is. */
let located: ((position: typeof LYON) => void) | undefined;
let refused: ((failure: { code: number; PERMISSION_DENIED: number }) => void) | undefined;

beforeEach(() => {
  vi.stubGlobal(
    'fetch',
    fakeApi({
      'GET /api/area_activities': { member: [] },
      'GET /api/area_proposals': { member: [], totalItems: 0 },
    }).fetch,
  );
  vi.stubGlobal('IntersectionObserver', undefined);
  Object.defineProperty(navigator, 'geolocation', {
    configurable: true,
    value: {
      getCurrentPosition: (success: typeof located, failure: typeof refused) => {
        located = success;
        refused = failure;
      },
    },
  });
});

afterEach(() => mounted.unmount());

async function open(query = '') {
  mounted = await mountView(
    View,
    { name: 'land-proposals', path: '/land-proposals' },
    `/land-proposals${query}`,
    ['land-proposal', 'land-proposal-new', 'land-requests'],
  );
  await settle();
}

function near() {
  return mounted.router.currentRoute.value.query.near;
}

function locateButton() {
  return mounted.element.querySelector<HTMLButtonElement>('[data-locate]');
}

async function locate() {
  locateButton()?.click();
  await settle();
}

describe('the search around the person', () => {
  it('goes to the URL, to about a kilometre', async () => {
    await open();
    await locate();
    expect(locateButton()?.disabled).toBe(true);

    located?.(LYON);
    await settle();

    expect(near()).toBe('45.77,4.83');
    expect(mounted.element.textContent).toContain('Autour de moi');
    expect(locateButton()).toBeNull();
  });

  it('never reaches the page the person went to meanwhile', async () => {
    await open();
    await locate();

    await mounted.router.push('/land-proposal/abc');
    located?.(LYON);
    await settle();

    expect(mounted.router.currentRoute.value.fullPath).toBe('/land-proposal/abc');
  });

  it('does not come back once the search was reset', async () => {
    await open('?type=garden');
    await locate();

    button(mounted.element, 'Effacer les filtres')?.click();
    await settle();
    expect(mounted.router.currentRoute.value.fullPath).toBe('/land-proposals');
    expect(locateButton()?.disabled).toBe(false);
    located?.(LYON);
    refused?.({ code: 1, PERMISSION_DENIED: 1 });
    await settle();

    expect(near()).toBeUndefined();
    expect(mounted.element.querySelector('[role=alert]')).toBeNull();
  });

  it('is not said to be around them when the point comes with the link', async () => {
    await open(`?near=${LILLE}`);
    expect(mounted.element.textContent).toContain('Autour d’un point');

    await locate();
    located?.(LYON);
    await settle();

    expect(near()).toBe('45.77,4.83');
    expect(mounted.element.textContent).not.toContain('Autour d’un point');
  });

  it('still is around them when they come back to the list', async () => {
    await open();
    await locate();
    located?.(LYON);
    await settle();

    await mounted.router.push('/land-proposal/abc');
    mounted.router.back();
    await settle();

    expect(near()).toBe('45.77,4.83');
    expect(mounted.element.textContent).not.toContain('Autour d’un point');
  });
});
