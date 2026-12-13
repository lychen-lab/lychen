import path from 'node:path';

import type { ConfigEnv, PluginOption, UserConfig } from 'vite';
import { afterEach, describe, expect, it, vi } from 'vitest';

import { defineSsgViteConfig } from './defineSsgViteConfig';
import { ssgOptions } from './ssgOptions';

const BUILD: ConfigEnv = { command: 'build', mode: 'production', isSsrBuild: false };

function configFor(env: ConfigEnv): UserConfig {
  return defineSsgViteConfig({ dirname: '/repo/projects/website', port: 5140 })(env);
}

function names(options: PluginOption[] = []): string[] {
  return options.flatMap((option): string[] => {
    if (Array.isArray(option)) {
      return names(option);
    }
    return option && 'name' in option ? [option.name] : [];
  });
}

describe('defineSsgViteConfig', () => {
  afterEach(() => {
    vi.unstubAllEnvs();
  });

  it('serves on the port, `@` being the website src/, with the shared vite-ssg options', () => {
    const config = configFor(BUILD);

    expect(config.server?.port).toBe(5140);
    expect(config.resolve?.alias).toEqual({ '@': path.resolve('/repo/projects/website', 'src') });
    expect(config.ssgOptions).toBe(ssgOptions);
  });

  it('makes no dev certificate under vitest or CI, and serves plain HTTP there', () => {
    const config = configFor(BUILD);

    expect(config.server?.https).toBeUndefined();
    expect(names(config.plugins)).not.toContain('vite:plugin:mkcert');
  });

  it('leaves the runtime configuration to the browser outside the SSR build', () => {
    expect(configFor(BUILD).define).toEqual({
      'window.__PRODUCTION__APP__CONF__': 'window.__PRODUCTION__APP__CONF__',
    });
  });

  it("gives the SSR build the build's environment, the host placeholder by default", () => {
    vi.stubEnv('VITE_APP_ID', 'website');
    vi.stubEnv('VITE_UNHEAD_HOST', '');
    const define = configFor({ ...BUILD, isSsrBuild: true }).define ?? {};

    expect(JSON.parse(define['window.__PRODUCTION__APP__CONF__'])).toEqual({
      VITE_APP_ID: 'website',
      VITE_UNHEAD_HOST: '${HOST}',
    });

    vi.stubEnv('VITE_UNHEAD_HOST', 'lychen.example');
    const host = configFor({ ...BUILD, isSsrBuild: true }).define ?? {};

    expect(JSON.parse(host['window.__PRODUCTION__APP__CONF__']).VITE_UNHEAD_HOST).toBe(
      'lychen.example',
    );
  });
});
