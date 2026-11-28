import { encode } from 'uqr';
import { afterEach, describe, expect, it, vi } from 'vitest';

import { mushroomLogQrContent } from '../qr/mushroomLogQr';
import { createJsQrDetector } from './jsQrDetector';

const content = mushroomLogQrContent(
  'https://myko.example',
  '0198a2b4-7c1e-7d3a-9f10-5b6c7d8e9f01',
);

/**
 * The pixels of a QR code as a camera would give them: `scale` pixels a module, four modules of
 * quiet zone, light ground and dark modules (or the reverse for `inverted`), as RGBA.
 */
function renderQrPixels(text: string, options: { scale: number; inverted?: boolean }) {
  const { data, size } = encode(text, { ecc: 'M', border: 4 });
  const width = size * options.scale;
  const pixels = new Uint8ClampedArray(width * width * 4);

  for (let y = 0; y < width; y++) {
    for (let x = 0; x < width; x++) {
      const dark = data[Math.floor(y / options.scale)]?.[Math.floor(x / options.scale)] === true;
      const value = dark !== (options.inverted ?? false) ? 0 : 255;
      pixels.set([value, value, value, 255], (y * width + x) * 4);
    }
  }

  return { pixels, width };
}

/**
 * A page whose canvas gives back these pixels, whatever is drawn on it, and the video frame of the
 * same size as the camera would show it.
 */
function stubPage({ pixels, width }: { pixels: Uint8ClampedArray; width: number }) {
  const canvas = {
    width: 0,
    height: 0,
    getContext: () => ({ drawImage: vi.fn(), getImageData: () => ({ data: pixels }) }),
  };
  const createElement = vi.fn(() => canvas);
  vi.stubGlobal('document', { createElement });

  return {
    canvas,
    createElement,
    frame: { videoWidth: width, videoHeight: width } as HTMLVideoElement,
  };
}

describe('createJsQrDetector', () => {
  afterEach(() => {
    vi.unstubAllGlobals();
    vi.doUnmock('jsqr');
    vi.resetModules();
  });

  it.each([
    ['a printed label', { scale: 6 }],
    ['a light code on a dark ground', { scale: 6, inverted: true }],
    ['a code shown small, as at arm length', { scale: 3 }],
  ])('reads %s', async (_name, options) => {
    const { frame } = stubPage(renderQrPixels(content, options));
    const detector = await createJsQrDetector();

    expect(await detector?.detect(frame)).toBe(content);
  });

  it('finds nothing on a blank frame', async () => {
    const { frame } = stubPage({
      pixels: new Uint8ClampedArray(200 * 200 * 4).fill(255),
      width: 200,
    });
    const detector = await createJsQrDetector();

    expect(await detector?.detect(frame)).toBeUndefined();
  });

  it('says there is nothing when the code is empty', async () => {
    const { frame } = stubPage(renderQrPixels(content, { scale: 6 }));
    vi.resetModules();
    vi.doMock('jsqr', () => ({ default: () => ({ data: '' }) }));
    const { createJsQrDetector: createWithEmptyCode } = await import('./jsQrDetector');
    const detector = await createWithEmptyCode();

    expect(await detector?.detect(frame)).toBeUndefined();
  });

  it('does not decode a frame before the camera has started', async () => {
    stubPage(renderQrPixels(content, { scale: 6 }));
    const detector = await createJsQrDetector();

    expect(await detector?.detect({ videoWidth: 0, videoHeight: 0 } as HTMLVideoElement)).toBe(
      undefined,
    );
  });

  it('draws a large frame small enough to decode between two frames', async () => {
    const { canvas } = stubPage({ pixels: new Uint8ClampedArray(640 * 360 * 4), width: 640 });
    const detector = await createJsQrDetector();

    await detector?.detect({ videoWidth: 1920, videoHeight: 1080 } as HTMLVideoElement);

    expect([canvas.width, canvas.height]).toEqual([640, 360]);
  });

  it('makes the canvas once, not at every frame', async () => {
    const { createElement, frame } = stubPage(renderQrPixels(content, { scale: 6 }));
    const detector = await createJsQrDetector();

    await detector?.detect(frame);
    await detector?.detect(frame);

    expect(createElement).toHaveBeenCalledOnce();
  });

  it('has no detector when the page has no canvas', async () => {
    vi.stubGlobal('document', undefined);

    expect(await createJsQrDetector()).toBeUndefined();
  });

  it('has no detector when the library does not load', async () => {
    stubPage(renderQrPixels(content, { scale: 6 }));
    vi.resetModules();
    vi.doMock('jsqr', () => {
      throw new Error('Failed to fetch dynamically imported module');
    });
    const { createJsQrDetector: createWithoutLibrary } = await import('./jsQrDetector');

    expect(await createWithoutLibrary()).toBeUndefined();
  });
});
