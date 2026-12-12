// moon builds everything that follows a project's dependencies from its moon.yml `dependsOn`:
// the project graph (deploy.yml and auto-label-pr.yml redeploy and label `--affected
// --downstream deep`), the `project://^` inputs and `^:` deps of the checks, and the tsconfig
// references that `moon sync projects` writes. An `@lychen/*` import still resolves without it,
// as Yarn hoists every workspace into the root node_modules: a library imported but not
// declared changes without marking the projects that bundle it affected, and nothing fails.
// For every npm workspace that moon knows, this check fails on:
// - an `@lychen/*` import of another workspace that its moon.yml `dependsOn` does not list;
// - a `dependsOn` entry that none of its sources imports, unless ALLOWED lists it (a dependency
//   that is not an import: an image's sources, the app an E2E suite runs against);
// - a `dependsOn` workspace that its package.json does not list (`workspace:*`), or the reverse:
//   moon also reads dependencies from package.json, so an edge there and not in moon.yml would
//   be a second source, and moon 2.6 does not write package.json from moon.yml;
// - an `@lychen/*` import of no workspace.
// It reads the project's git-tracked .ts, .tsx, .mts, .cts, .js, .mjs, .cjs, .vue and .css files
// (configs such as vite.config.ts included), outside generated/, node_modules/ and dist/ and
// outside the projects nested in it.

import { execFileSync } from 'node:child_process';
import { existsSync, readFileSync } from 'node:fs';
import { join, matchesGlob } from 'node:path';

export const description =
  "Every @lychen/* import is in the importer's moon.yml dependsOn, and every dependsOn entry is imported";

// Dependencies that no source imports, as `<project>` → `<dependency>` globs (`*` within one
// segment), each with its reason. An entry that matches no dependency is an error too, so that
// no exemption outlives the dependency it was written for.
const ALLOWED = [
  // The shared Dockerfile and Caddyfile an image is built from (deploy-tags.mjs requires them):
  // the dependency makes a change to them rebuild and redeploy the image.
  { project: '*', dependency: 'docker-*' },
  { project: '*', dependency: 'caddy-*' },
  // The E2E suites run against the app they test, started by Playwright's webServer (myko) or
  // with its API (tera): a change to it reruns them.
  { project: '*-tests-e2e', dependency: '*-app' },
  { project: '*-tests-e2e', dependency: '*-api' },
];

const SOURCE = /\.(?:[cm]?[jt]s|tsx|vue|css)$/;
const SKIPPED = /(?:^|\/)(?:generated|node_modules|dist)\//;
// The specifier of an import, an export from, a dynamic import, a require, a vi.mock, or a CSS
// @import / @plugin / @reference: its package name only (`@lychen/<name>`).
const IMPORT =
  /(?:\bfrom|\bimport|\bimport\s*\(|\brequire\s*\(|\bvi\.mock\s*\(|@import|@plugin|@reference)\s*['"](@lychen\/[a-z0-9-]+)(?:\/[^'"]*)?['"]/g;

function run(root, command, args) {
  return execFileSync(command, args, {
    cwd: root,
    encoding: 'utf8',
    maxBuffer: 1 << 28,
    stdio: ['ignore', 'pipe', 'pipe'],
  });
}

function readJson(path) {
  return JSON.parse(readFileSync(path, 'utf8'));
}

export default async function check({ root }) {
  // moon 2 prints JSON whatever the terminal: it has no --json flag.
  const projects = JSON.parse(run(root, 'moon', ['query', 'projects']))
    .projects.filter(({ source }) => existsSync(join(root, source, 'package.json')))
    .map(({ id, source, config }) => {
      const manifest = readJson(join(root, source, 'package.json'));
      // moon.yml's entries: a string, or an object without `source: implicit`, which moon
      // adds for each workspace dependency it reads from package.json.
      const declared = new Set(
        (config?.dependsOn ?? [])
          .filter((entry) => typeof entry === 'string' || entry.source !== 'implicit')
          .map((entry) => (typeof entry === 'string' ? entry : entry.id)),
      );
      const fromManifest = ['dependencies', 'devDependencies', 'peerDependencies'].flatMap(
        (field) =>
          Object.entries(manifest[field] ?? {})
            .filter(([, range]) => String(range).startsWith('workspace:'))
            .map(([name]) => name),
      );
      return { id, source, name: manifest.name, declared, fromManifest, imports: new Map() };
    })
    .sort((a, b) => a.id.localeCompare(b.id));

  const byName = new Map(projects.map((project) => [project.name, project]));
  const byId = new Map(projects.map((project) => [project.id, project]));
  // The deepest project first, so that a file belongs to the project nested in another.
  const owners = [...projects].sort((a, b) => b.source.length - a.source.length);

  const files = run(root, 'git', ['ls-files', '-z'])
    .split('\0')
    .filter((file) => SOURCE.test(file) && !SKIPPED.test(file));
  for (const file of files) {
    const owner = owners.find(({ source }) => file.startsWith(`${source}/`));
    if (!owner || !existsSync(join(root, file))) {
      continue;
    }
    for (const [, name] of readFileSync(join(root, file), 'utf8').matchAll(IMPORT)) {
      if (name !== owner.name && !owner.imports.has(name)) {
        owner.imports.set(name, file);
      }
    }
  }

  const errors = [];
  const allowedUsed = new Set();
  for (const { id, source, declared, fromManifest, imports } of projects) {
    const imported = new Set();
    for (const [name, file] of imports) {
      const dependency = byName.get(name);
      if (!dependency) {
        errors.push(`${file} imports ${name}, which is no workspace of the monorepo`);
        continue;
      }
      imported.add(dependency.id);
      if (!declared.has(dependency.id)) {
        errors.push(
          `${id} imports ${name} (${file}) without depending on it: add ${dependency.id} to dependsOn in ${source}/moon.yml and "${name}": "workspace:*" to its package.json, then run \`moon sync projects\` (tsconfig references)`,
        );
      }
    }

    for (const dependency of [...declared].sort()) {
      if (imported.has(dependency)) {
        continue;
      }
      const allowed = ALLOWED.findIndex(
        (entry) => matchesGlob(id, entry.project) && matchesGlob(dependency, entry.dependency),
      );
      if (allowed >= 0) {
        allowedUsed.add(allowed);
        continue;
      }
      errors.push(
        `${id} depends on ${dependency}, which none of its sources imports: remove it from ${source}/moon.yml (and its package.json and tsconfig.json), or add it to ALLOWED in this check with the reason`,
      );
    }

    for (const name of fromManifest) {
      const dependency = byName.get(name);
      if (dependency && !declared.has(dependency.id)) {
        errors.push(
          `${source}/package.json depends on ${name}, which ${source}/moon.yml does not list: add ${dependency.id} to its dependsOn, or remove it from package.json`,
        );
      }
    }
    for (const dependency of declared) {
      const { name } = byId.get(dependency) ?? {};
      if (name && !fromManifest.includes(name)) {
        errors.push(
          `${id} depends on ${dependency}, which ${source}/package.json does not list: add "${name}": "workspace:*" to it`,
        );
      }
    }
  }

  ALLOWED.forEach((entry, index) => {
    if (!allowedUsed.has(index)) {
      errors.push(
        `ALLOWED in this check lists ${entry.project} → ${entry.dependency}, which matches no unimported dependency: remove it`,
      );
    }
  });

  return errors;
}
