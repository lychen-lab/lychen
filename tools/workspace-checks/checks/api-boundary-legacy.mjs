// eslint.config.js forbids an API's SDK and client outside its front lib (libs/vue/<api>-api),
// except in the tera components and pages that still call them directly, listed file by file in
// API_BOUNDARY_LEGACY while they move to endpoint composables. The list only shrinks. This check
// fails on:
// - a listed file that no longer exists or no longer imports an SDK or a client, so that no
//   exemption outlives the import it was written for and the rule bites on the file again;
// - a file added to the list since the branch forked from its base (the pull request's base
//   branch in CI, main elsewhere), as phpstan-baseline-guard.sh does for a PHPStan baseline;
// - a front lib whose package.json exports its client while no listed file imports it: the
//   export only serves the legacy files (tera-api's ./client/useTeraApi) and goes with the last.

import { execFileSync } from 'node:child_process';
import { existsSync, readdirSync, readFileSync } from 'node:fs';
import { join } from 'node:path';

export const description =
  'The files eslint.config.js exempts from the API front-lib boundary still import an SDK or a client, and none was added';

const CONFIG = 'eslint.config.js';
const LIST = /const API_BOUNDARY_LEGACY = \[([^\]]*)\]/;
// What the rule forbids, in an import, an export from or a dynamic import: an SDK
// (`@lychen/typescript-<api>-api-sdk`, any subpath) or a front lib's client
// (`@lychen/vue-<api>-api/client/...`). A specifier left in a comment or any other string does
// not count. Group 1 is the front lib of a client.
const FORBIDDEN =
  /(?:\bfrom|\bimport|\bimport\s*\()\s*['"]@lychen\/(?:typescript-[a-z0-9-]+-api-sdk|(vue-[a-z0-9-]+-api)\/client)(?:\/[^'"]*)?['"]/g;

function entries(source) {
  const list = source.match(LIST);

  return list ? [...list[1].matchAll(/'([^']+)'/g)].map(([, file]) => file) : null;
}

function git(root, args) {
  try {
    return execFileSync('git', args, {
      cwd: root,
      encoding: 'utf8',
      maxBuffer: 1 << 26,
      stdio: ['ignore', 'pipe', 'ignore'],
    });
  } catch {
    return null;
  }
}

// The list at the commit the branch forked from, or null when there is nothing to compare: no
// common history with the base, or no list there yet.
function listAtFork(root, base) {
  const fork = git(root, ['merge-base', 'HEAD', base])?.trim();
  const source = fork ? git(root, ['show', `${fork}:${CONFIG}`]) : null;

  return source === null ? null : entries(source);
}

export default async function check({ root }) {
  const listed = entries(readFileSync(join(root, CONFIG), 'utf8'));
  if (listed === null) {
    return [`${CONFIG}: no \`const API_BOUNDARY_LEGACY = [...]\` list found`];
  }

  const errors = [];
  // The front libs whose client a listed file imports.
  const clientsInUse = new Set();
  for (const file of listed) {
    const path = join(root, file);
    if (!existsSync(path)) {
      errors.push(`${file}: listed in API_BOUNDARY_LEGACY (${CONFIG}) but does not exist`);
      continue;
    }
    const imports = [...readFileSync(path, 'utf8').matchAll(FORBIDDEN)];
    if (imports.length === 0) {
      errors.push(
        `${file}: imports no SDK nor client any more, remove it from API_BOUNDARY_LEGACY (${CONFIG})`,
      );
    }
    for (const [, frontLib] of imports) {
      if (frontLib) {
        clientsInUse.add(frontLib);
      }
    }
  }

  const base = `origin/${process.env.GITHUB_BASE_REF || 'main'}`;
  const before = listAtFork(root, base);
  if (before !== null) {
    const known = new Set(before);
    for (const file of listed.filter((entry) => !known.has(entry))) {
      errors.push(
        `${file}: added to API_BOUNDARY_LEGACY (${CONFIG}) since ${base}, which only shrinks: import an endpoint composable instead`,
      );
    }
  }

  const frontLibs = join(root, 'libs/vue');
  for (const dir of readdirSync(frontLibs).filter((name) => name.endsWith('-api'))) {
    const manifest = join(frontLibs, dir, 'package.json');
    if (!existsSync(manifest)) {
      continue;
    }
    const exported = Object.keys(JSON.parse(readFileSync(manifest, 'utf8')).exports ?? {});
    for (const subpath of exported.filter((key) => /^\.\/client(?:\/|$)/.test(key))) {
      if (!clientsInUse.has(`vue-${dir}`)) {
        errors.push(
          `libs/vue/${dir}/package.json: exports ${subpath}, which no file of API_BOUNDARY_LEGACY (${CONFIG}) imports any more: remove it`,
        );
      }
    }
  }

  return errors;
}
