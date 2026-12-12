import path from 'node:path';

import type { Plugin, PluginOption } from 'vite';
import { describe, expect, it, vi } from 'vitest';

import { definePwaViteConfig, type PwaViteConfigOptions } from './definePwaViteConfig';

// The PWA plugin keeps its options to itself: this one shows them.
vi.mock('vite-plugin-pwa', () => ({
  VitePWA: (options: unknown) => ({ name: 'vite-plugin-pwa', options }),
}));

const OPTIONS: PwaViteConfigOptions = {
  dirname: '/repo/projects/espace/app',
  port: 5810,
  host: 'app.espace.lychen.local',
  name: 'Espace',
  description: 'Espace application from Lychen ecosystem',
  iconsDir: 'logos/espace',
};

function pluginsOf(options: PluginOption[] = []): Plugin[] {
  return options.flatMap((option): Plugin[] => {
    if (Array.isArray(option)) {
      return pluginsOf(option);
    }
    return option && 'name' in option ? [option] : [];
  });
}

function names(plugins?: PluginOption[]): string[] {
  return pluginsOf(plugins).map(({ name }) => name);
}

describe('definePwaViteConfig', () => {
  it('serves on the port, `@` being the app src/', () => {
    const config = definePwaViteConfig(OPTIONS);

    expect(config.server?.port).toBe(5810);
    expect(config.resolve?.alias).toEqual({ '@': path.resolve(OPTIONS.dirname, 'src') });
    expect(config.build?.sourcemap).toBe(true);
  });

  it('builds the web app manifest from the options', () => {
    const pwa = pluginsOf(definePwaViteConfig(OPTIONS).plugins).find(
      ({ name }) => name === 'vite-plugin-pwa',
    ) as unknown as { options: { registerType: string; manifest: Record<string, unknown> } };

    expect(pwa.options.registerType).toBe('autoUpdate');
    expect(pwa.options.manifest).toMatchObject({
      name: 'Espace',
      short_name: 'Espace',
      description: 'Espace application from Lychen ecosystem',
      display: 'standalone',
    });
    expect(pwa.options.manifest.icons).toEqual([
      { src: 'logos/espace/pwa-64x64.png', sizes: '64x64', type: 'image/png' },
      { src: 'logos/espace/pwa-192x192.png', sizes: '192x192', type: 'image/png' },
      { src: 'logos/espace/pwa-512x512.png', sizes: '512x512', type: 'image/png' },
      {
        src: 'logos/espace/maskable-icon-512x512.png',
        sizes: '512x512',
        type: 'image/png',
        purpose: 'maskable',
      },
    ]);
  });

  it('makes no dev certificate under vitest or CI, and serves plain HTTP there', () => {
    const config = definePwaViteConfig(OPTIONS);

    expect(config.server?.https).toBeUndefined();
    expect(names(config.plugins)).not.toContain('vite:plugin:mkcert');
  });

  it('reads the configuration at runtime unless told not to', () => {
    expect(names(definePwaViteConfig(OPTIONS).plugins)).toContain('vite-plugin-env-runtime');
    expect(names(definePwaViteConfig({ ...OPTIONS, envRuntime: false }).plugins)).not.toContain(
      'vite-plugin-env-runtime',
    );
  });

  it('adds Vue DevTools only when asked', () => {
    expect(names(definePwaViteConfig(OPTIONS).plugins)).not.toContain('vite-plugin-vue-devtools');
    expect(names(definePwaViteConfig({ ...OPTIONS, devTools: true }).plugins)).toContain(
      'vite-plugin-vue-devtools',
    );
  });

  it("adds the app's plugins last and merges its overrides", () => {
    const config = definePwaViteConfig({
      ...OPTIONS,
      plugins: [{ name: 'app-plugin' }],
      overrides: { build: { target: 'es2024' } },
    });

    expect(names(config.plugins).at(-1)).toBe('app-plugin');
    expect(config.build).toEqual({ sourcemap: true, target: 'es2024' });
  });
});
