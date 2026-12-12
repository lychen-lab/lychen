// A library's path gives its moon id and its package name
// (docs/conventions/naming-and-placement.md): libs/<language>/<name>, two levels deep, id
// <language>-<name>, package @lychen/<id> for a TypeScript or Vue library and lychen/<name> for a
// PHP one. The one exception: a PHP library's id is lychen-php-<name>, from which the OpenAPI sync
// workflow derives each PHP SDK's target.
// Libraries nested one level deeper, each the only child of its folder, made each new domain
// copy whichever shape it saw first, and their ids could not be found from their paths.
// This check fails on a library at any other depth, an id that its path does not give, and a
// package.json or composer.json name that its path does not give.

import { execFileSync } from 'node:child_process';
import { existsSync, readFileSync } from 'node:fs';
import { join } from 'node:path';

export const description =
  'Every library sits at libs/<language>/<name>, with the moon id and package name its path gives';

function expectedId(language, name) {
  return language === 'php' ? `lychen-php-${name}` : `${language}-${name}`;
}

function manifestName(root, source, file) {
  const path = join(root, source, file);
  return existsSync(path) ? JSON.parse(readFileSync(path, 'utf8')).name : undefined;
}

export default async function check({ root }) {
  // moon 2 prints JSON whatever the terminal: it has no --json flag.
  const { projects } = JSON.parse(
    execFileSync('moon', ['query', 'projects'], {
      cwd: root,
      encoding: 'utf8',
      maxBuffer: 1 << 28,
      stdio: ['ignore', 'pipe', 'pipe'],
    }),
  );
  projects.sort((a, b) => a.source.localeCompare(b.source));

  const errors = [];
  for (const { id, source } of projects) {
    const segments = source.split('/');
    if (segments[0] !== 'libs') {
      continue;
    }
    if (segments.length !== 3) {
      errors.push(
        `${id} sits at ${source}: move it to libs/<language>/<name>, two levels deep, with the id <language>-<name>`,
      );
      continue;
    }
    const [, language, name] = segments;
    const derived = expectedId(language, name);
    if (id !== derived) {
      errors.push(`${source}/moon.yml has the id ${id}: its path gives ${derived}`);
    }
    const npmName = manifestName(root, source, 'package.json');
    if (npmName !== undefined && npmName !== `@lychen/${derived}`) {
      errors.push(`${source}/package.json is named ${npmName}: its path gives @lychen/${derived}`);
    }
    const composerName = manifestName(root, source, 'composer.json');
    if (composerName !== undefined && composerName !== `lychen/${name}`) {
      errors.push(
        `${source}/composer.json is named ${composerName}: its path gives lychen/${name}`,
      );
    }
  }

  return errors;
}
