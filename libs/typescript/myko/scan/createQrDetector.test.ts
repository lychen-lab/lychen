import { afterEach, beforeEach, describe, expect, it, vi } from 'vitest';

const FRAME = {} as HTMLVideoElement;
const jsqrLoaded = vi.fn();

// A fresh module registry for each test, so that "jsQR was loaded" means loaded by this test.
async function importCreateQrDetector() {
  const { createQrDetector } = await import('./createQrDetector');

  return createQrDetector;
}

describe('createQrDetector', () => {
  beforeEach(() => {
    vi.resetModules();
    jsqrLoaded.mockClear();
    vi.doMock('jsqr', () => {
      jsqrLoaded();
      return { default: () => null };
    });
  });

  afterEach(() => {
    vi.unstubAllGlobals();
    vi.doUnmock('jsqr');
  });

  it("takes the browser's own detector, and does not even load the library", async () => {
    vi.stubGlobal(
      'BarcodeDetector',
      class {
        static getSupportedFormats = async () => ['qr_code'];
        detect = async () => [{ rawValue: 'native' }];
      },
    );

    const detector = await (await importCreateQrDetector())();

    expect(await detector?.detect(FRAME)).toBe('native');
    expect(jsqrLoaded).not.toHaveBeenCalled();
  });

  it('takes the library where the browser has no detector', async () => {
    vi.stubGlobal('BarcodeDetector', undefined);
    vi.stubGlobal('document', { createElement: () => ({ getContext: () => ({}) }) });

    const detector = await (await importCreateQrDetector())();

    expect(detector).toBeDefined();
    expect(jsqrLoaded).toHaveBeenCalledOnce();
  });

  it('has no detector when neither can be made', async () => {
    vi.stubGlobal('BarcodeDetector', undefined);
    vi.stubGlobal('document', undefined);

    expect(await (await importCreateQrDetector())()).toBeUndefined();
  });
});
