import { createJsQrDetector } from './jsQrDetector';
import { createBarcodeQrDetector, type QrDetector } from './qrDetector';

/**
 * What reads the frames of the scanner: the browser's own `BarcodeDetector` where there is one
 * (Chrome on Android), jsQR everywhere else (Safari on iOS, Firefox), and nothing where neither
 * can be made. The library is not even loaded when the browser's detector is there.
 */
export async function createQrDetector(): Promise<QrDetector | undefined> {
  return (await createBarcodeQrDetector()) ?? (await createJsQrDetector());
}
