import { afterEach, describe, expect, it, vi } from 'vitest';

import { createQrDetector } from './createQrDetector';

const jsqr = vi.hoisted(() => ({ loaded: vi.fn() }));

vi.mock('jsqr', () => {
  jsqr.loaded();
  return { default: () => null };
});

const FRAME = {} as HTMLVideoElement;

function stubBrowserDetector() {
  vi.stubGlobal(
    'BarcodeDetector',
    class {
      static getSupportedFormats = async () => ['qr_code'];
      detect = async () => [{ rawValue: 'native' }];
    },
  );
}

describe('createQrDetector', () => {
  afterEach(() => {
    vi.unstubAllGlobals();
  });

  it("takes the browser's own detector, and does not even load the library", async () => {
    stubBrowserDetector();

    const detector = await createQrDetector();

    expect(await detector?.detect(FRAME)).toBe('native');
    expect(jsqr.loaded).not.toHaveBeenCalled();
  });

  it('takes the library where the browser has no detector', async () => {
    vi.stubGlobal('BarcodeDetector', undefined);
    vi.stubGlobal('document', {
      createElement: () => ({ getContext: () => ({}) }),
    });

    const detector = await createQrDetector();

    expect(detector).toBeDefined();
    expect(jsqr.loaded).toHaveBeenCalledOnce();
  });

  it('has no detector when neither can be made', async () => {
    vi.stubGlobal('BarcodeDetector', undefined);
    vi.stubGlobal('document', undefined);

    expect(await createQrDetector()).toBeUndefined();
  });
});
