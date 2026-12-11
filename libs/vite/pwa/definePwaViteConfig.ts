import path from 'node:path';

import { mergeConfig, type PluginOption, type UserConfig } from 'vite';
import vue from '@vitejs/plugin-vue';
import mkcert from 'vite-plugin-mkcert';
import { VitePWA } from 'vite-plugin-pwa';
import tailwindcss from '@tailwindcss/vite';
import vueDevTools from 'vite-plugin-vue-devtools';
import EnvRuntime from 'vite-plugin-env-runtime';

// The Vite configuration of every PWA app (tag `pwa`). An app's vite.config.ts only gives what
// is its own:
//
//   export default definePwaViteConfig({
//     dirname: import.meta.dirname,
//     port: 5810,
//     host: 'app.espace.lychen.local',
//     name: 'Espace',
//     description: 'Espace application from Lychen ecosystem',
//     iconsDir: 'logos/espace',
//   });
//
// The SSG websites have theirs in libs/vite/ssg (defineSsgViteConfig).

type EnvRuntimeOptions = NonNullable<Parameters<typeof EnvRuntime>[0]>;

export interface PwaViteConfigOptions {
  /** The app's directory, `import.meta.dirname` in its vite.config.ts: `@` is its `src/`. */
  dirname: string;
  /** The dev server's port, one per frontend of the monorepo. */
  port: number;
  /** The host the dev server's certificate (mkcert) is made for, e.g. `app.espace.lychen.local`. */
  host: string;
  /** The web app manifest's `name` and `short_name`. */
  name: string;
  /** The web app manifest's `description`. */
  description: string;
  /** The folder of the manifest's icons, under `public/` (`pwa-64x64.png`, ...). */
  iconsDir: string;
  /**
   * vite-plugin-env-runtime's options. The build then reads its VITE_* variables at runtime, from
   * the `config.js` that the image's entrypoint fills in. `false` bakes them into the build.
   */
  envRuntime?: EnvRuntimeOptions | false;
  /** Adds Vue DevTools to the dev server. */
  devTools?: boolean;
  /** Plugins added after the shared ones. */
  plugins?: PluginOption[];
  /** Merged over the shared configuration, with Vite's `mergeConfig`. */
  overrides?: UserConfig;
}

export function definePwaViteConfig({
  dirname,
  port,
  host,
  name,
  description,
  iconsDir,
  envRuntime = {},
  devTools = false,
  plugins = [],
  overrides,
}: PwaViteConfigOptions): UserConfig {
  // mkcert downloads and executes a shared binary: concurrent vitest/CI workers race on it
  // (ETXTBSY), and dev certificates are pointless there. Without its certificate, the dev server
  // speaks plain HTTP.
  const withCertificate = !process.env.VITEST && !process.env.CI;

  const config: UserConfig = {
    server: {
      https: withCertificate ? {} : undefined,
      port,
    },
    plugins: [
      devTools && vueDevTools(),
      tailwindcss(),
      envRuntime !== false && EnvRuntime(envRuntime),
      withCertificate && mkcert({ hosts: [host] }),
      vue({
        template: {
          transformAssetUrls: {
            includeAbsolute: false,
          },
        },
      }),
      VitePWA({
        registerType: 'autoUpdate',
        manifest: {
          name,
          short_name: name,
          description,
          theme_color: '#ffffff',
          display: 'standalone',
          icons: [
            { src: `${iconsDir}/pwa-64x64.png`, sizes: '64x64', type: 'image/png' },
            { src: `${iconsDir}/pwa-192x192.png`, sizes: '192x192', type: 'image/png' },
            { src: `${iconsDir}/pwa-512x512.png`, sizes: '512x512', type: 'image/png' },
            {
              src: `${iconsDir}/maskable-icon-512x512.png`,
              sizes: '512x512',
              type: 'image/png',
              purpose: 'maskable',
            },
          ],
        },
      }),
      ...plugins,
    ],
    resolve: {
      alias: {
        '@': path.resolve(dirname, './src'),
      },
    },
    build: {
      sourcemap: true,
    },
  };

  return overrides ? mergeConfig(config, overrides) : config;
}
