import type { QrDetector } from './qrDetector';

/** What is used of jsQR: the pixels of an image in, the text of the QR code on it (or `null`) out. */
type JsQrDecode = (
  pixels: Uint8ClampedArray,
  width: number,
  height: number,
  options?: { inversionAttempts?: 'attemptBoth' },
) => { data: string } | null;

/**
 * The longest side of the picture jsQR reads, in pixels. A phone's camera gives 1080p or more: at
 * that size one decoding takes longer than the scanner's 250 ms between two frames, while a label
 * held at arm's length is still hundreds of pixels wide at 640.
 */
const MAX_SIDE_PX = 640;

/** Loads jsQR only when a browser needs it: the library is a chunk of its own, not in the first load. */
async function loadJsQr(): Promise<JsQrDecode> {
  const module = (await import('jsqr')) as unknown as {
    default: JsQrDecode | { default: JsQrDecode };
  };
  // The package is a UMD build: depending on the tool that reads it, the function is the default
  // export, or the default export of the default export.
  return typeof module.default === 'function' ? module.default : module.default.default;
}

/**
 * A `QrDetector` on jsQR (pure JavaScript, no browser API), for the browsers without
 * `BarcodeDetector`: Safari on iOS and Firefox. `undefined` when it cannot be made (the library does
 * not load, or the page has no canvas): the scanner then offers the manual search by label.
 *
 * Both a dark code on a light ground and the reverse are read: the labels are printed today, and
 * engraved steel will not always be darker than its code.
 */
export async function createJsQrDetector(): Promise<QrDetector | undefined> {
  let decode: JsQrDecode;
  try {
    decode = await loadJsQr();
  } catch {
    return undefined;
  }

  if (typeof document === 'undefined') {
    return undefined;
  }
  const canvas = document.createElement('canvas');
  const context = canvas.getContext('2d', { willReadFrequently: true });
  if (!context) {
    return undefined;
  }

  return {
    async detect(frame) {
      const sourceWidth = frame.videoWidth;
      const sourceHeight = frame.videoHeight;
      if (!sourceWidth || !sourceHeight) {
        // The camera has not started yet.
        return undefined;
      }

      const scale = Math.min(1, MAX_SIDE_PX / Math.max(sourceWidth, sourceHeight));
      const width = Math.round(sourceWidth * scale);
      const height = Math.round(sourceHeight * scale);
      canvas.width = width;
      canvas.height = height;
      context.drawImage(frame, 0, 0, width, height);

      const code = decode(context.getImageData(0, 0, width, height).data, width, height, {
        inversionAttempts: 'attemptBoth',
      });

      return code?.data ? code.data : undefined;
    },
  };
}
