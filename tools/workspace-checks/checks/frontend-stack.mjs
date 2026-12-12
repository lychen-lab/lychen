// A TypeScript or Vue project gets lint, format, typecheck and test from
// .moon/tasks/frontend.yml only if its moon.yml sets `stack: frontend`, the
// file's inheritedBy condition. Without it, moon gives the project none of them
// and says nothing: its code is never linted, format-checked, type-checked on
// its own or tested, in CI or by the pre-commit hook. This check fails on every
// project whose language is typescript or javascript and whose stack is not
// frontend, unless EXCEPTIONS lists it with its reason.

import { execFileSync } from 'node:child_process';

export const description =
  'Every TypeScript or JavaScript project sets `stack: frontend`, so it inherits the frontend checks';

const LANGUAGES = new Set(['typescript', 'javascript']);
const STACK = 'frontend';

// Project id → why it has no `stack: frontend`. An entry for a project that is
// gone, is not TypeScript or JavaScript, or now sets the stack is an error too,
// so that no exception outlives its reason. A project that only needs to drop
// one inherited task takes the stack and excludes that task instead
// (`workspace.inheritedTasks.exclude`): a Playwright suite drops Vitest's
// `test`, which would collect its *.spec.ts.
const EXCEPTIONS = {
  'workspace-checks':
    "Node tooling, not a frontend: its own `lint` runs these checks, and frontend.yml's `lint` (ESLint after vue-tsc) would merge into it",
};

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
  projects.sort((a, b) => a.id.localeCompare(b.id));

  const errors = [];
  const ids = new Set(projects.map(({ id }) => id));
  for (const id of Object.keys(EXCEPTIONS).sort()) {
    if (!ids.has(id)) {
      errors.push(`${id} is listed in EXCEPTIONS but is no project: remove it from this check`);
    }
  }

  for (const { id, source, language, stack } of projects) {
    const exception = Object.hasOwn(EXCEPTIONS, id);
    if (!LANGUAGES.has(language)) {
      if (exception) {
        errors.push(
          `${id} is listed in EXCEPTIONS but its language is ${language}: remove it from this check`,
        );
      }
      continue;
    }
    if (stack === STACK) {
      if (exception) {
        errors.push(
          `${id} is listed in EXCEPTIONS but sets \`stack: ${STACK}\`: remove it from this check`,
        );
      }
      continue;
    }
    if (!exception) {
      errors.push(
        `${id} (${language}, stack ${stack}) does not set \`stack: ${STACK}\`: add it to ${source}/moon.yml, so that it inherits lint, format, typecheck and test from .moon/tasks/frontend.yml, or list it in EXCEPTIONS in this check with the reason`,
      );
    }
  }

  return errors;
}
