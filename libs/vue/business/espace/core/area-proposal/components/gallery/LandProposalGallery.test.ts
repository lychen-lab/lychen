// @vitest-environment jsdom
import { afterEach, describe, expect, it } from 'vitest';
import { click, mountComponent } from '../../../testing/dom';
import LandProposalGallery from './LandProposalGallery.vue';

let mounted: ReturnType<typeof mountComponent> | undefined;

afterEach(() => mounted?.unmount());

const PHOTOS = [
  { uuid: 'a', url: 'https://storage.test/a.jpg' },
  { uuid: 'b', url: 'https://storage.test/b.jpg' },
  { uuid: 'c', url: 'https://storage.test/c.jpg' },
];

describe('LandProposalGallery', () => {
  it('shows the placeholder, said to be no photo, when there is none', () => {
    mounted = mountComponent(LandProposalGallery, {
      photos: [],
      title: 'Potager',
      placeholder: '/placeholder.svg',
    });

    const images = [...mounted.element.querySelectorAll('img')];
    expect(images.map((image) => image.getAttribute('src'))).toEqual(['/placeholder.svg']);
    expect(images[0]?.alt).toBe('Illustration : cet espace n’a pas encore de photo');
    expect(mounted.element.querySelector('button')).toBeNull();
  });

  it('shows the photos in their order, each said, and which one is on screen', async () => {
    mounted = mountComponent(LandProposalGallery, {
      photos: PHOTOS,
      title: 'Potager',
      placeholder: '/placeholder.svg',
    });
    const element = mounted.element;

    expect([...element.querySelectorAll('img')].map((image) => [image.src, image.alt])).toEqual([
      ['https://storage.test/a.jpg', 'Potager, photo 1 sur 3'],
      ['https://storage.test/b.jpg', 'Potager, photo 2 sur 3'],
      ['https://storage.test/c.jpg', 'Potager, photo 3 sur 3'],
    ]);
    expect(element.querySelector('[data-counter]')?.textContent?.trim()).toBe('1 / 3');
    const previous = element.querySelector<HTMLButtonElement>('[aria-label="Photo précédente"]');
    expect(previous?.disabled).toBe(true);

    await click(element.querySelector('[aria-label="Photo suivante"]'));

    expect(element.querySelector('[data-counter]')?.textContent?.trim()).toBe('2 / 3');
    expect(previous?.disabled).toBe(false);
  });

  it('has no buttons for a single photo', () => {
    mounted = mountComponent(LandProposalGallery, {
      photos: PHOTOS.slice(0, 1),
      title: 'Potager',
      placeholder: '/placeholder.svg',
    });

    expect(mounted.element.querySelector('button')).toBeNull();
    expect(mounted.element.querySelector('[data-counter]')).toBeNull();
  });
});
