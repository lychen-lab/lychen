// @vitest-environment jsdom
import { afterEach, beforeEach, describe, expect, it, vi } from 'vitest';
import { button, deferred, fakeApi, json, mountView, settle } from '@/testing/mountView';
import View from './View.vue';

vi.hoisted(() => vi.stubEnv('VITE_ESPACE_API_URL', 'https://api.test'));

const UUID = '0195d0b4-6e4f-7a1c-9d2e-3f4a5b6c7d8e';
const PHOTO = '0195d0b4-6e4f-7a1c-9d2e-000000000001';
const SUBMIT = 'Soumettre à la modération';
const PROPOSAL = {
  uuid: UUID,
  title: 'Potager',
  description: 'Un grand terrain.',
  place: 'draft',
  activities: [],
  photos: [],
};

const api = fakeApi({});
let mounted: Awaited<ReturnType<typeof mountView>>;

beforeEach(async () => {
  api.answers[`GET /api/area_proposals/${UUID}`] = PROPOSAL;
  api.answers['GET /api/area_activities'] = { member: [] };
  vi.stubGlobal('fetch', api.fetch);
  mounted = await mountView(
    View,
    { name: 'my-land-proposal', path: '/mine/:uuid' },
    `/mine/${UUID}`,
    ['my-land-proposals', 'land-proposal-edit', 'land-proposal'],
  );
  await settle();
});

afterEach(() => {
  mounted.unmount();
  api.requests.length = 0;
});

async function choose(...names: string[]) {
  const input = mounted.element.querySelector<HTMLInputElement>('input[type=file]')!;
  const files = names.map((name) => new File(['x'], name, { type: 'image/jpeg' }));
  Object.defineProperty(input, 'files', { value: files, configurable: true });
  input.dispatchEvent(new Event('change', { bubbles: true }));
  await settle();
}

describe('my land proposal', () => {
  it('is not submitted while its photos upload: those left would be refused', async () => {
    expect(button(mounted.element, SUBMIT)?.disabled).toBe(false);
    const stored = deferred<Response>();
    const pending = { uuid: PHOTO, status: 'pending', uploadUrl: 'https://storage.test/photo' };
    api.answers[`POST /api/area_proposals/${UUID}/photos`] = () => json(pending, 201);
    api.answers['PUT /photo'] = () => stored.promise;
    api.answers[`PATCH /api/area_proposal_photos/${PHOTO}/confirm`] = {
      ...pending,
      status: 'ready',
      uploadUrl: null,
    };

    await choose('a.jpg', 'b.jpg');

    expect(api.requests).toContain('PUT /photo');
    expect(button(mounted.element, SUBMIT)?.disabled).toBe(true);

    stored.resolve(new Response(null, { status: 200 }));
    // The second one answers at once.
    api.answers['PUT /photo'] = () => new Response(null, { status: 200 });
    await settle();
    await settle();

    expect(api.requests.filter((request) => request.endsWith('/confirm'))).toHaveLength(2);
    expect(button(mounted.element, SUBMIT)?.disabled).toBe(false);
  });
});
