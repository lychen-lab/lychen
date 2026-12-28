/**
 * A published proposal's public page, `?id=<uuid>`: one prerendered page that reads its proposal in
 * the browser, so that any proposal has one, and that the page hydrates as it was prerendered.
 */
export const ROUTE_SPACE = {
  path: 'space',
  component: () => import('./View.vue'),
  name: 'space',
} as const;
