import path from 'node:path';

import { defineConfig, loadEnv, type UserConfigFnObject } from 'vite';
import vue from '@vitejs/plugin-vue';
import mkcert from 'vite-plugin-mkcert';
import tailwindcss from '@tailwindcss/vite';
import vueDevTools from 'vite-plugin-vue-devtools';
import EnvRuntime from 'vite-plugin-env-runtime';

// With its extension: Vite's config loader leaves every package import, this library included,
// to Node, whose ESM resolver adds none.
import { ssgOptions } from './ssgOptions.ts';

// The Vite configuration of every SSG website (tag `ssg`, built by `vite-ssg build`). A website's
// vite.config.ts only gives what is its own:
//
//   export default defineSsgViteConfig({ dirname: import.meta.dirname, port: 5140 });
//
// The PWA apps have theirs in libs/vite/pwa (definePwaViteConfig).

export interface SsgViteConfigOptions {
  /** The website's directory, `import.meta.dirname` in its vite.config.ts: `@` is its `src/`. */
  dirname: string;
  /** The dev server's port, one per frontend of the monorepo. */
  port: number;
}

export function defineSsgViteConfig({ dirname, port }: SsgViteConfigOptions): UserConfigFnObject {
  return defineConfig(({ isSsrBuild, mode }) => {
    const env = loadEnv(mode, process.cwd(), '');
    // mkcert downloads and executes a shared binary: concurrent vitest/CI workers race on it
    // (ETXTBSY), and dev certificates are pointless there. Without its certificate, the dev
    // server speaks plain HTTP.
    const withCertificate = !process.env.VITEST && !process.env.CI;

    return {
      server: {
        https: withCertificate ? {} : undefined,
        port,
      },
      define: {
        // vite-plugin-env-runtime reads the VITE_* variables from this global, which the
        // browser loads at runtime (config.js). It does not exist where the SSR build renders
        // the pages: there it is the build's environment. The literal ${HOST} placeholder keeps
        // the build host-agnostic: the image's entrypoint substitutes it (envsubst) at start.
        'window.__PRODUCTION__APP__CONF__': isSsrBuild
          ? JSON.stringify({
              VITE_APP_ID: process.env.VITE_APP_ID ?? env.VITE_APP_ID,
              VITE_UNHEAD_HOST: process.env.VITE_UNHEAD_HOST || env.VITE_UNHEAD_HOST || '${HOST}',
            })
          : 'window.__PRODUCTION__APP__CONF__',
      },
      plugins: [
        vueDevTools(),
        tailwindcss(),
        EnvRuntime(),
        withCertificate &&
          mkcert({
            hosts: [process.env.VITE_UNHEAD_HOST || 'localhost'],
          }),
        vue({
          template: {
            transformAssetUrls: {
              includeAbsolute: false,
            },
          },
        }),
      ],
      resolve: {
        alias: {
          '@': path.resolve(dirname, './src'),
        },
      },
      ssgOptions,
    };
  });
}
