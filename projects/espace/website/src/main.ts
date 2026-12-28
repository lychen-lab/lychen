import './stylesheet/main.css';

import App from './App.vue';
import routes from './router/routes';
import { ViteSSGScaffold } from '@lychen/vite-ssg/SSGScaffold';
import { QueryClient, VueQueryPlugin } from '@tanstack/vue-query';

// A query client for each app vite-ssg creates (each prerendered page, then the browser's): the
// public listings are fetched in the browser only (useMounted).
export const createApp = ViteSSGScaffold(App, routes, ({ app }) => {
  app.use(VueQueryPlugin, {
    queryClient: new QueryClient({ defaultOptions: { queries: { retry: 1, staleTime: 60_000 } } }),
  });
});
