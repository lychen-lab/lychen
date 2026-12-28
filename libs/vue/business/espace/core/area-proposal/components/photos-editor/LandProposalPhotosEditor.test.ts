// @vitest-environment jsdom
import { afterEach, describe, expect, it, vi } from 'vitest';
import { click, flushPromises, mountComponent } from '../../../testing/dom';
import LandProposalPhotosEditor from './LandProposalPhotosEditor.vue';

let mounted: ReturnType<typeof mountComponent> | undefined;

afterEach(() => mounted?.unmount());

const PHOTOS = [
  { uuid: 'a', url: 'https://storage.test/a.jpg' },
  { uuid: 'b', url: 'https://storage.test/b.jpg' },
];

function render(props: Record<string, unknown> = {}) {
  mounted = mountComponent(LandProposalPhotosEditor, { photos: PHOTOS, editable: true, ...props });
  return mounted.element;
}

function file(name: string, type: string, size = 1000): File {
  const chosen = new File(['x'], name, { type });
  Object.defineProperty(chosen, 'size', { value: size });
  return chosen;
}

/** Chooses files in the file input, as a person does. */
async function choose(root: ParentNode, files: File[]) {
  const input = root.querySelector<HTMLInputElement>('[data-add]');
  if (!input) {
    throw new Error('No file input');
  }
  Object.defineProperty(input, 'files', { value: files, configurable: true });
  input.dispatchEvent(new Event('change'));
  await flushPromises();
}

function alerts(root: ParentNode): string[] {
  return [...root.querySelectorAll('[role=alert] li')].map((li) => li.textContent?.trim() ?? '');
}

describe('LandProposalPhotosEditor', () => {
  it('shows the photos, the first as the cover, and how many of ten', () => {
    const element = render();

    expect(element.querySelector('h2')?.textContent?.trim()).toBe('Photos (2/10)');
    expect(
      [...element.querySelectorAll('[data-photo]')].map((li) => li.textContent?.trim()),
    ).toEqual(['Couverture', '']);
  });

  it('emits the files a photo may be, and names those it leaves out', async () => {
    const onAdd = vi.fn();
    const element = render({ onAdd });
    const kept = file('jardin.jpg', 'image/jpeg');

    await choose(element, [
      kept,
      file('plan.gif', 'image/gif'),
      file('panorama.png', 'image/png', 6 * 1024 * 1024),
    ]);

    expect(onAdd).toHaveBeenCalledWith([kept]);
    expect(alerts(element)).toEqual([
      'plan.gif n’est ni un JPEG, ni un PNG, ni un WebP.',
      'panorama.png dépasse 5 Mo.',
    ]);
  });

  it('keeps no more files than the places left', async () => {
    const onAdd = vi.fn();
    const photos = Array.from({ length: 8 }, (_, index) => ({
      uuid: `p${index}`,
      url: `https://storage.test/${index}.jpg`,
    }));
    const element = render({ onAdd, photos, uploading: 1 });
    const files = ['a', 'b', 'c'].map((name) => file(`${name}.webp`, 'image/webp'));

    await choose(element, files);

    expect(onAdd).toHaveBeenCalledWith(files.slice(0, 1));
    expect(alerts(element)).toEqual([
      'Une annonce a 10 photos au plus : 2 fichier(s) laissé(s) de côté.',
    ]);
  });

  it('moves and removes a photo', async () => {
    const onMove = vi.fn();
    const onRemove = vi.fn();
    const element = render({ onMove, onRemove });

    await click(element.querySelector('[data-photo=b] [data-move-before]'));
    await click(element.querySelector('[data-photo=a] [data-remove]'));

    expect(onMove).toHaveBeenCalledWith('b', 0);
    expect(onRemove).toHaveBeenCalledWith('a');
    expect(element.querySelector('[data-photo=a] [data-move-before]')).toBeNull();
    expect(element.querySelector('[data-photo=b] [data-move-after]')).toBeNull();
  });

  it('only shows the photos when they cannot change', () => {
    const element = render({ editable: false });

    expect(element.querySelector('[data-add]')).toBeNull();
    expect(element.querySelector('[data-remove]')).toBeNull();
  });

  it('shows what the API answered', () => {
    const element = render({ errorMessage: 'L’envoi de la photo a échoué.' });

    expect(alerts(element)).toEqual(['L’envoi de la photo a échoué.']);
  });
});
