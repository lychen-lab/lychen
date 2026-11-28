/**
 * The origin a log's QR code points at: the one the printed labels must open for good, which is not
 * necessarily the one the app runs on (a staging build, a laptop on `https://localhost:5820`, an
 * installed PWA behind another host name).
 *
 * `configured` is the deployment's value (`VITE_MYKO_APP_URL`). It is only used when it is an http(s)
 * address; anything else (unset, empty, blanks, the `${MYKO_APP_URL}` an image's entrypoint leaves
 * when the variable is not in the container's environment, a path-only value, `javascript:…`) falls
 * back to `fallbackOrigin`, the origin the app runs on in local runs. Without a fallback (a
 * production build: a printed label is for good), there is no origin, and no label to print.
 */
export function resolveMushroomLogQrOrigin(
  configured: string | undefined,
  fallbackOrigin: string | undefined,
): string | undefined {
  if (fallbackOrigin === undefined) {
    return httpOrigin(configured);
  }
  return httpOrigin(configured) ?? new URL(fallbackOrigin).origin;
}

function httpOrigin(value: string | undefined): string | undefined {
  const trimmed = value?.trim();

  if (!trimmed) {
    return undefined;
  }

  let url: URL;
  try {
    url = new URL(trimmed);
  } catch {
    return undefined;
  }

  return url.protocol === 'http:' || url.protocol === 'https:' ? url.origin : undefined;
}
