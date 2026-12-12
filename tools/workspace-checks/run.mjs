// Runs the repository-wide structural checks: `moon run workspace-checks:lint`,
// which the QG's Lint job runs with every project's lint.
//
// A check is one file, checks/<name>.mjs, run in file name order:
//
//   export const description = 'What it guarantees, on one line';
//   export default async function check({ root }) {
//     return []; // One string per error: an empty list passes.
//   }
//
// `root` is the workspace root, as an absolute path. A check uses Node's
// built-ins only (no npm dependency). It needs no input of its own: the lint
// task's inputs (moon.yml) already cover the whole workspace.

/* eslint-disable no-console -- a command line tool: its output is the report */

import { readdir } from 'node:fs/promises';
import { join, resolve } from 'node:path';
import { fileURLToPath, pathToFileURL } from 'node:url';

const root = resolve(process.argv[2] ?? fileURLToPath(new URL('../..', import.meta.url)));
const checksDir = fileURLToPath(new URL('checks', import.meta.url));
const files = (await readdir(checksDir)).filter((file) => file.endsWith('.mjs')).sort();

if (files.length === 0) {
  console.error(`No check in ${checksDir}`);
  process.exit(1);
}

let failed = 0;
for (const file of files) {
  const name = file.slice(0, -'.mjs'.length);
  let description = '';
  let errors;
  try {
    const module = await import(pathToFileURL(join(checksDir, file)).href);
    if (typeof module.default !== 'function' || typeof module.description !== 'string') {
      errors = ['must export a `description` string and a default `check` function'];
    } else {
      description = module.description;
      errors = await module.default({ root });
      if (!Array.isArray(errors)) {
        errors = [`returned ${typeof errors} instead of an array of error strings`];
      }
    }
  } catch (error) {
    errors = [`crashed: ${error?.stack ?? error}`];
  }

  console.log(`${errors.length === 0 ? 'OK  ' : 'FAIL'} ${name}: ${description}`);
  for (const error of errors) {
    console.log(`       - ${error}`);
  }
  if (errors.length > 0) {
    failed++;
  }
}

if (failed > 0) {
  console.error(`\n${failed} of ${files.length} workspace checks failed`);
  process.exit(1);
}
