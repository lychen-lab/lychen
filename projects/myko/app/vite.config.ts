import { loadEnv, type ConfigEnv, type UserConfig } from 'vite';
import { definePwaViteConfig } from '@lychen/vite-pwa/definePwaViteConfig';

const config = definePwaViteConfig({
  dirname: import.meta.dirname,
  port: 5820,
  host: 'app.myko.lychen.local',
  name: 'Myko',
  description: 'Myko, mushroom cultivation from the Lychen ecosystem',
  iconsDir: 'icons',
  // The fake login's switch is resolved at build time, never at runtime: a production build
  // replaces it with undefined, so neither the variable nor the fake login reach the bundle.
  envRuntime: { exclude: ['VITE_MYKO_FAKE_AUTH'] },
});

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
