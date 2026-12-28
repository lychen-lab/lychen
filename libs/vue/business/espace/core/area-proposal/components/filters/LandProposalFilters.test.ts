// @vitest-environment jsdom
import { afterEach, describe, expect, it, vi } from 'vitest';
import { click, flushPromises, mountComponent } from '../../../testing/dom';
import LandProposalCard from '../card/LandProposalCard.vue';
import LandProposalFilters from './LandProposalFilters.vue';

let mounted: ReturnType<typeof mountComponent> | undefined;

afterEach(() => mounted?.unmount());

function render(props: Record<string, unknown> = {}) {
  mounted = mountComponent(LandProposalFilters, { filters: { radius: 10 }, ...props });
  return mounted.element;
}

async function pick(root: ParentNode, filter: string, value: string) {
  const select = root.querySelector<HTMLSelectElement>(`[data-filter=${filter}]`);
  if (!select) {
    throw new Error(`No ${filter} filter`);
  }
  select.value = value;
  select.dispatchEvent(new Event('change'));
  await flushPromises();
}

describe('LandProposalFilters', () => {
  it('emits the kind of space and the smallest surface chosen, and their removal', async () => {
    const onUpdate = vi.fn();
    const element = render({ onUpdate });

    await pick(element, 'areaType', 'greenhouse');
    await pick(element, 'minSurface', '500');
    await pick(element, 'areaType', '');

    expect(onUpdate.mock.calls).toEqual([
      [{ areaType: 'greenhouse' }],
      [{ minSurface: 500 }],
      [{ areaType: undefined }],
    ]);
  });

  it('asks the screen to locate the person, and waits while it does', async () => {
    const onLocate = vi.fn();
    const element = render({ onLocate });

    await click(element.querySelector('[data-locate]'));
    expect(onLocate).toHaveBeenCalledOnce();
    mounted?.unmount();

    const waiting = render({ locating: true });
    const button = waiting.querySelector<HTMLButtonElement>('[data-locate]');
    expect(button?.disabled).toBe(true);
    expect(button?.textContent?.trim()).toBe('Localisation…');
  });

  it('around a point, changes the radius or stops searching there', async () => {
    const onUpdate = vi.fn();
    const element = render({
      onUpdate,
      filters: { near: { latitude: 45.77, longitude: 4.83 }, radius: 10 },
    });
    expect(element.querySelector('[data-locate]')).toBeNull();

    await pick(element, 'radius', '50');
    await click(element.querySelector('[data-clear-location]'));

    expect(onUpdate.mock.calls).toEqual([[{ radius: 50 }], [{ near: undefined }]]);
  });

  it('says a point is the person’s only when it is, and still offers to locate them', async () => {
    const near = { latitude: 45.77, longitude: 4.83 };
    const mine = render({ filters: { near, radius: 10 } });
    expect(mine.textContent).toContain('Autour de moi');
    mounted?.unmount();

    const onLocate = vi.fn();
    const shared = render({ filters: { near, radius: 10 }, isPointShared: true, onLocate });
    expect(shared.textContent).toContain('Autour d’un point');
    const locate = shared.querySelector('[data-locate]');
    expect(locate?.textContent?.trim()).toBe('Autour de moi');
    await click(locate);
    expect(onLocate).toHaveBeenCalledOnce();
  });

  it('keeps a value a shared link carries that its lists do not offer', () => {
    const element = render({ filters: { minSurface: 250, radius: 10 } });
    const surfaces = [
      ...element.querySelectorAll<HTMLOptionElement>('[data-filter=minSurface] option'),
    ].map((option) => option.value);

    expect(surfaces).toEqual(['', '10', '50', '100', '250', '500', '1000']);
    expect(element.querySelector<HTMLSelectElement>('[data-filter=minSurface]')?.value).toBe('250');
  });

  it('says why it could not locate the person', () => {
    const element = render({ locationError: 'Votre position n’a pas pu être trouvée.' });

    expect(element.querySelector('[role=alert]')?.textContent?.trim()).toBe(
      'Votre position n’a pas pu être trouvée.',
    );
  });
});

describe('LandProposalCard', () => {
  const PROPOSAL = { uuid: 'a', title: 'Potager', description: 'Un grand terrain.' };

  it('shows how far the space is, once a search gives it', () => {
    mounted = mountComponent(LandProposalCard, {
      proposal: { ...PROPOSAL, distance: 3.4 },
      image: '/a.jpg',
    });
    expect(mounted.element.querySelector('[data-distance]')?.textContent?.trim()).toBe(
      '3,4\u202Fkm',
    );
    mounted.unmount();

    mounted = mountComponent(LandProposalCard, { proposal: PROPOSAL, image: '/a.jpg' });
    expect(mounted.element.querySelector('[data-distance]')).toBeNull();
  });

  it('shows an altitude, sea level included, only when it knows one', () => {
    mounted = mountComponent(LandProposalCard, {
      proposal: { ...PROPOSAL, altitude: 0 },
      image: '/a.jpg',
    });
    expect(mounted.element.querySelector('[data-altitude]')?.textContent?.trim()).toBe('0\u202Fm');
    mounted.unmount();

    // The public read says nothing of it.
    mounted = mountComponent(LandProposalCard, { proposal: PROPOSAL, image: '/a.jpg' });
    expect(mounted.element.querySelector('[data-altitude]')).toBeNull();
  });
});
