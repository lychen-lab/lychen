// @vitest-environment jsdom
import { afterEach, describe, expect, it, vi } from 'vitest';
import { fakeApi, mountView, settle } from '@/testing/mountView';
import View from './View.vue';

vi.hoisted(() => vi.stubEnv('VITE_ESPACE_API_URL', 'https://api.test'));

const UUID = '0195d0b4-6e4f-7a1c-9d2e-3f4a5b6c7d8e';
const PROPOSAL = {
  uuid: UUID,
  title: 'Potager',
  description: 'Un grand terrain.',
  city: 'Lyon',
  postalCode: '69001',
  place: 'verification',
  areaType: 'garden',
  waterAccess: true,
  activities: [],
  rules: ['Appelez-moi au 06 00 00 00 00.'],
  photos: [
    { uuid: '0195d0b4-6e4f-7a1c-9d2e-000000000001', url: 'https://storage.test/1.jpg' },
    { uuid: '0195d0b4-6e4f-7a1c-9d2e-000000000002', url: 'https://storage.test/2.jpg' },
  ],
};

let mounted: Awaited<ReturnType<typeof mountView>> | undefined;

async function open(proposal: Record<string, unknown>) {
  const api = fakeApi({
    [`GET /api/area_proposals/${UUID}`]: proposal,
    'GET /api/area_activities': { member: [] },
  });
  vi.stubGlobal('fetch', api.fetch);
  mounted = await mountView(
    View,
    { name: 'moderation-listing', path: '/moderation/:tab(proposals|requests)/:uuid' },
    `/moderation/proposals/${UUID}`,
    ['moderation'],
  );
  await settle();
  return mounted.element;
}

afterEach(() => mounted?.unmount());

describe('the moderation of a listing', () => {
  it('shows all that publishing it makes public', async () => {
    const element = await open(PROPOSAL);

    const photos = [...element.querySelectorAll('img')].map((image) => image.src);
    expect(photos).toEqual(['https://storage.test/1.jpg', 'https://storage.test/2.jpg']);
    expect(element.textContent).toContain('Appelez-moi au 06 00 00 00 00.');
    expect(element.textContent).toContain('69001 Lyon');
    expect(element.querySelector('[data-fact=area_type]')).not.toBeNull();
    expect(element.querySelector('[data-amenity=water_access]')).not.toBeNull();
  });

  it('shows no illustration in place of photos that are not there', async () => {
    const element = await open({ ...PROPOSAL, photos: [] });

    expect(element.textContent).toContain('Potager');
    expect(element.querySelector('img')).toBeNull();
  });
});
