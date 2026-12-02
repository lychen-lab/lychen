import path from 'node:path';

import { loadEnv, type ConfigEnv, type UserConfig } from 'vite';
import vue from '@vitejs/plugin-vue';
import mkcert from 'vite-plugin-mkcert';
import { VitePWA } from 'vite-plugin-pwa';
import tailwindcss from '@tailwindcss/vite';
import EnvRuntime from 'vite-plugin-env-runtime';

// mkcert downloads and executes a shared binary; concurrent vitest/CI workers race on it (ETXTBSY)
// and dev certs are pointless there. Without its certificate, the dev server speaks plain HTTP.
const withCertificate = !process.env.VITEST && !process.env.CI;

const config: UserConfig = {
  server: {
    https: withCertificate ? {} : undefined,
    port: 5820,
  },
  plugins: [
    tailwindcss(),
    // The fake login's switch is resolved at build time, never at runtime: a production build
    // replaces it with undefined, so neither the variable nor the fake login reach the bundle.
    EnvRuntime({ exclude: ['VITE_MYKO_FAKE_AUTH'] }),
    withCertificate &&
      mkcert({
        hosts: ['app.myko.lychen.local'],
      }),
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
        name: 'Myko',
        short_name: 'Myko',
        description: 'Myko, mushroom cultivation from the Lychen ecosystem',
        theme_color: '#ffffff',
        display: 'standalone',
        icons: [
          {
            src: 'icons/pwa-64x64.png',
            sizes: '64x64',
            type: 'image/png',
          },
          {
            src: 'icons/pwa-192x192.png',
            sizes: '192x192',
            type: 'image/png',
          },
          {
            src: 'icons/pwa-512x512.png',
            sizes: '512x512',
            type: 'image/png',
          },
          {
            src: 'icons/maskable-icon-512x512.png',
            sizes: '512x512',
            type: 'image/png',
            purpose: 'maskable',
          },
        ],
      },
    }),
  ],
  resolve: {
    alias: {
      '@': path.resolve(import.meta.dirname, './src'),
    },
  },
  build: {
    sourcemap: true,
  },
};

/**
 * A build never contains the fake login: `createAuth` reads its switch behind
 * `import.meta.env.DEV`, and this refuses to build at all when the switch is on (env files or the
 * shell), so that no build mode, however it is set, can turn it into a bundle.
 */
function refuseFakeAuthInBuild({ command, mode }: ConfigEnv): void {
  if (command !== 'build') {
    return;
  }

  const env = loadEnv(mode, import.meta.dirname, 'VITE_');
  if (env.VITE_MYKO_FAKE_AUTH === 'true') {
    throw new Error(
      'VITE_MYKO_FAKE_AUTH=true is for `vite dev` only: unset it to build (projects/myko/README.md).',
    );
  }
}

export default (configEnv: ConfigEnv): UserConfig => {
  refuseFakeAuthInBuild(configEnv);
  return config;
};
