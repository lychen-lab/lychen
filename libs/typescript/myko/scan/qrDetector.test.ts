import { afterEach, describe, expect, it, vi } from 'vitest';

import { createBarcodeQrDetector } from './qrDetector';

const FRAME = {} as HTMLVideoElement;

function stubBarcodeDetector(options: {
  formats?: string[] | 'unknown';
  codes?: { rawValue: string }[];
  throwOnConstruct?: boolean;
}) {
  const detect = vi.fn(async () => options.codes ?? []);
  const constructed = vi.fn();
  const formats =
    options.formats === 'unknown' ? undefined : (options.formats ?? ['qr_code', 'ean_13']);

  class FakeBarcodeDetector {
    constructor(constructorOptions?: { formats?: string[] }) {
      if (options.throwOnConstruct) {
        throw new Error('unsupported format');
      }
      constructed(constructorOptions);
    }

    detect = detect;

    static getSupportedFormats = formats === undefined ? undefined : async () => formats;
  }

  vi.stubGlobal('BarcodeDetector', FakeBarcodeDetector);

  return { detect, constructed };
}

describe('createBarcodeQrDetector', () => {
  afterEach(() => {
    vi.unstubAllGlobals();
  });

  it('has no detector where the browser has no BarcodeDetector', async () => {
    vi.stubGlobal('BarcodeDetector', undefined);

    expect(await createBarcodeQrDetector()).toBeUndefined();
  });

  it('has no detector where BarcodeDetector does not read QR codes', async () => {
    const { constructed } = stubBarcodeDetector({ formats: ['ean_13', 'code_128'] });

    expect(await createBarcodeQrDetector()).toBeUndefined();
    expect(constructed).not.toHaveBeenCalled();
  });

  it('asks only for QR codes, and lets the constructor judge when formats are not listed', async () => {
    const { constructed } = stubBarcodeDetector({ formats: 'unknown' });

    expect(await createBarcodeQrDetector()).toBeDefined();
    expect(constructed).toHaveBeenCalledWith({ formats: ['qr_code'] });
  });

  it('has no detector when the constructor refuses', async () => {
    stubBarcodeDetector({ throwOnConstruct: true });

    expect(await createBarcodeQrDetector()).toBeUndefined();
  });

  it('reads the content of the first code on the frame', async () => {
    const { detect } = stubBarcodeDetector({
      codes: [{ rawValue: 'first' }, { rawValue: 'second' }],
    });
    const detector = await createBarcodeQrDetector();

    expect(await detector?.detect(FRAME)).toBe('first');
    expect(detect).toHaveBeenCalledWith(FRAME);
  });

  it('says there is nothing when no code is on the frame, or the code is empty', async () => {
    stubBarcodeDetector({ codes: [] });
    const none = await createBarcodeQrDetector();
    stubBarcodeDetector({ codes: [{ rawValue: '' }] });
    const empty = await createBarcodeQrDetector();

    expect(await none?.detect(FRAME)).toBeUndefined();
    expect(await empty?.detect(FRAME)).toBeUndefined();
  });
});
