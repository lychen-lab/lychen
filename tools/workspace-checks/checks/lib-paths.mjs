// A library's path gives its moon id and its package name
// (docs/conventions/naming-and-placement.md): libs/<language>/<name>, two levels deep, id
// <language>-<name>, package @lychen/<id> for a TypeScript or Vue library and lychen/<name> for a
// PHP one. The one exception: a PHP library's id is lychen-php-<name>, from which the OpenAPI sync
// workflow derives each PHP SDK's target.
// The front's business libraries sit deeper, one package per part of a domain:
// libs/vue/business/<domain>/<api|core|store>, id vue-business-<domain>-<part>.
// Libraries nested one level deeper, each the only child of its folder, made each new domain
// copy whichever shape it saw first, and their ids could not be found from their paths.
// This check fails on a library at any other place, an id that its path does not give, and a
// package.json or composer.json name that its path does not give.

import { execFileSync } from 'node:child_process';
import { existsSync, readFileSync } from 'node:fs';
import { join } from 'node:path';

export const description =
  'Every library sits at libs/<language>/<name>, or libs/vue/business/<domain>/<part>, with the moon id and package name its path gives';

const BUSINESS_PARTS = ['api', 'core', 'store'];
const BUSINESS_PATH = `libs/vue/business/<domain>/<${BUSINESS_PARTS.join('|')}>`;

function expectedId(language, name) {
  return language === 'php' ? `lychen-php-${name}` : `${language}-${name}`;
}

// The <language> and <name> a library's path gives, or undefined for a path no library may have.
function parsePath(segments) {
  const [, language, name] = segments;
  if (language === 'vue' && name === 'business') {
    const [domain, part] = segments.slice(3);
    return segments.length === 5 && BUSINESS_PARTS.includes(part)
      ? { language, name: `business-${domain}-${part}` }
      : undefined;
  }
  return segments.length === 3 ? { language, name } : undefined;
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
    const parsed = parsePath(segments);
    if (!parsed) {
      errors.push(
        `${id} sits at ${source}: move it to libs/<language>/<name>, two levels deep, with the id <language>-<name>, or to ${BUSINESS_PATH} for a part of a domain's front`,
      );
      continue;
    }
    const { language, name } = parsed;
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
