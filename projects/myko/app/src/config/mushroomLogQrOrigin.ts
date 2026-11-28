import { resolveMushroomLogQrOrigin } from '@lychen/typescript-myko/qr/mushroomLogQrOrigin';

/**
 * The origin written in the QR codes of the labels: `VITE_MYKO_APP_URL` (`MYKO_APP_URL` in the
 * container). Every screen that draws or prints a QR code takes it from here, never from
 * `window.location`: a label printed from a laptop or a staging build must still open the real app
 * (projects/myko/CLAUDE.md, "App conventions").
 *
 * In development, an unset value falls back to the origin the app runs on. A production build has
 * no fallback, as a printed label is for good: unset, this is undefined, and there is no origin to
 * print on a label.
 */
export function getMushroomLogQrOrigin(): string | undefined {
  return resolveMushroomLogQrOrigin(
    import.meta.env.VITE_MYKO_APP_URL,
    import.meta.env.DEV ? window.location.origin : undefined,
  );
}
