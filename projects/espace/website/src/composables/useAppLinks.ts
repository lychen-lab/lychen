import { computed, type ComputedRef } from 'vue';
import { appLinks, type AppLinks } from '@lychen/typescript-espace/links/appLinks';
import { useMounted } from './useMounted';

/**
 * The calls to action, to the app once `VITE_ESPACE_APP_URL` gives its address, to the Tally forms
 * until then. The prerendered pages do not know the address, which the browser reads at runtime
 * (config.js), and hydration keeps the attributes it was given: the links are the Tally ones
 * until the page is mounted, then follow the address.
 */
export function useAppLinks(): ComputedRef<AppLinks> {
  const mounted = useMounted();
  return computed(() => appLinks(mounted.value ? import.meta.env.VITE_ESPACE_APP_URL : undefined));
}
