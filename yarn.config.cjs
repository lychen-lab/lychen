// Yarn constraints: the conventions of every workspace's package.json. `yarn constraints`
// reports what breaks them, `yarn constraints --fix` fixes what it can (private, workspace:*).
// The yarn-constraints workspace check (tools/workspace-checks) runs it in the QG's Lint job.
//
// - Every workspace, the root included, is `"private": true`: nothing here is published.
// - Every workspace but the root is named `@lychen/<name>`. The workspace globs of the root
//   package.json list the real depths only, so a package.json that a tool writes elsewhere is no
//   workspace; this catches one they still pick up (a build output, a vendored package).
// - A dependency on another workspace is `workspace:*`, and every `@lychen/*` dependency is one.
// - An external package that two or more workspaces declare (dependencies or devDependencies,
//   the root included) is `catalog:` in each: its one range is in the `catalog` of .yarnrc.yml.
//   A package that a single workspace declares keeps its range there. A catalog entry that no
//   workspace uses goes.
// - Every entry of the root `resolutions` is recorded in RESOLUTIONS below, and every entry
//   there is still in `resolutions`. One that no longer applies to anything goes.
//
// Where a dependency goes (docs/conventions/toolchain.md): the root package.json holds only the
// tools that moon tasks call by bare name (eslint, prettier, vitest, vue-tsc), their plugins and
// peers, and what the root's own configs import; whatever a workspace's code or config imports
// otherwise, that workspace declares.

/* eslint-disable @typescript-eslint/no-require-imports -- Yarn reads its config as CommonJS */
const { readFileSync } = require('node:fs');
const { join } = require('node:path');

// The root `resolutions`, each with its reason (the advisories it keeps out, by GHSA id, with
// the vulnerable range) and when it goes. Review the list in every chore(deps) PR. Never
// downgrade: bump an entry within its major, and an exact pin needs a regression written here.
// - A floor, keyed by package name, raises the lowest version within the major that every
//   dependent already asks for. It applies to every dependent, future ones included, so it
//   keeps a new dependency or a stale lockfile entry from bringing a vulnerable version back.
//   It goes once the package leaves yarn.lock, which the constraints report. As it reaches every
//   dependent whatever its range, a floor that would force another major on a dependent
//   (js-yaml 4 on one asking ^3) is scoped to the dependents of its major instead.
// - An override, keyed `<parent>/<package>`, forces a version outside one parent's own range
//   (another major), and reaches no other dependent. It goes once the parent accepts a fixed
//   version, or leaves yarn.lock.
const RESOLUTIONS = {
  '@babel/core': {
    reason:
      'floor: GHSA-4x5r-pxfx-6jf8 (<= 7.29.0). Babel 7 comes with vite-plugin-vue-devtools (vite-plugin-vue-inspector asks ^7.23.0) and vite-plugin-pwa (workbox-build asks ^7.24.4)',
    exit: 'Babel 7 leaves yarn.lock',
  },
  '@babel/plugin-transform-modules-systemjs': {
    reason:
      'floor: GHSA-fv7c-fp4j-7gwp (7.12.0 to 7.29.3). @babel/preset-env (workbox-build) asks ^7.25.9',
    exit: 'Babel 7 leaves yarn.lock',
  },
  'cross-spawn': {
    reason:
      'floor: GHSA-ghv9-86vm-4v8m, GHSA-m6qr-m48x-3xhh, GHSA-w3gc-668g-rf8f (7.x < 7.1.1). @hey-api/shared (the SDK generator) pins 7.0.6 and eslint asks ^7.0.6',
    exit: 'cross-spawn 7 leaves yarn.lock',
  },
  '@hey-api/shared/semver': {
    reason:
      'floor, scoped as a global one would force 7 on the dependents of semver 6: GHSA-rfgr-cjwv-66j6 (7.x < 7.8.6, 6.x < 6.3.2). @hey-api/shared (the SDK generator) pins 7.8.4; the others ask ^6.3.1 or ^7.x, which take the fixed versions from yarn.lock',
    exit: '@hey-api/shared asks >= 7.8.6',
  },
  'fast-uri': {
    reason:
      'floor: GHSA-w74x-v6f9-j3xg, GHSA-qw65-cvwx-89v3 and 14 other host confusion and request forgery advisories (3.x < 3.1.9). ajv 8 (workbox-build) asks ^3.0.1',
    exit: 'fast-uri 3 leaves yarn.lock',
  },
  flatted: {
    reason:
      'floor: GHSA-rf6f-7fwh-wjgh (<= 3.4.1), GHSA-25h7-pfq9-p65f (< 3.4.0). flat-cache (eslint) asks ^3.4.2, already past both: the floor guards a new dependent',
    exit: 'flatted 3 leaves yarn.lock',
  },
  'js-yaml': {
    reason:
      'floor: GHSA-52cp-r559-cp3m, GHSA-5p4m-2wfm-xmqj, GHSA-2883-xcg3-v3hh (4.x < 4.3.2). @hey-api/json-schema-ref-parser (the SDK generator) pins 4.2.0. A dependent asking js-yaml 3 would be forced onto 4: scope the entry then',
    exit: 'js-yaml 4 leaves yarn.lock',
  },
  'micromark-extension-math/katex': {
    reason:
      'override: GHSA-238p-pmpm-9mq7 (< 0.18.2). micromark-extension-math (@eslint/markdown) asks ^0.16.0, which no release fixes',
    exit: 'micromark-extension-math accepts katex >= 0.18.2',
  },
  nanoid: {
    reason:
      'floor: GHSA-2v37-7h3g-55p8, GHSA-28wg-ghj8-5hjv, GHSA-xwg4-73v4-xw9w (3.x < 3.3.18). postcss asks ^3.3.20, already past them: the floor guards a new dependent of nanoid 3',
    exit: 'nanoid 3 leaves yarn.lock',
  },
  postcss: {
    reason:
      'floor: GHSA-r28c-9q8g-f849, GHSA-6g55-p6wh-862q, GHSA-fxqj-rqcc-2cmp, GHSA-qx2v-qp2m-jg93 and GHSA-7fh5-64p2-3v2j (<= 8.5.22). eslint-plugin-tailwindcss asks ^8.4.4, postcss-nested ^8.2.14',
    exit: 'postcss 8 leaves yarn.lock',
  },
  'oidc-client/serialize-javascript': {
    reason:
      'override: GHSA-5c6j-r48x-rmvq (RCE, <= 7.0.2), GHSA-qj8w-gfj5-8c6v (5.0.0 to 7.0.4), GHSA-m5mm-p8h7-m29v (< 7.1.3). oidc-client 1.11.5 (vue-oidc-client, from @lychen/vue-zitadel), unmaintained since 2021, asks ^4.0.0',
    exit: 'the Zitadel login drops vue-oidc-client and oidc-client',
  },
  '@rollup/plugin-terser/serialize-javascript': {
    reason:
      'floor, scoped as a global one would force 7 on oidc-client: GHSA-qj8w-gfj5-8c6v (< 7.0.5), GHSA-m5mm-p8h7-m29v (< 7.1.3). @rollup/plugin-terser (workbox-build) asks ^7.0.3',
    exit: '@rollup/plugin-terser asks >= 7.1.3, or the oidc-client override goes (then make it a global floor)',
  },
  sharp: {
    reason:
      'floor: GHSA-wq5f-xc86-pv6w (librsvg, < 0.35.5), GHSA-rgj7-g3m4-5g8c (libheif, < 0.35.4). @vite-pwa/assets-generator asks ^0.35.4, sharp-ico any version',
    exit: 'sharp 0.35 leaves yarn.lock (a new minor of sharp is a new major: move the floor with it)',
  },
  'node-gyp/tar': {
    reason:
      "override: 22 advisories that the last 7.x (7.5.24) still has, GHSA-wpwg-r92p-fjjh, GHSA-mhqm-9wj8-w7r4 and GHSA-7c32-79xj-j3jp (< 8.0.2) among them. node-gyp 13.1.0 (fsevents) asks ^7.5.7. tar 8 drops Node streams, which breaks node-gyp's header download, but node-gyp never runs here: Yarn's build scripts are disabled (enableScripts defaults to false) (#420)",
    exit: 'node-gyp accepts tar 8',
  },
  'vite-plugin-env-runtime/minimatch': {
    reason:
      'override: GHSA-g3hv-75wg-m249 (7.0.0 to 11.0.0), GHSA-c859-jr93-m5j4 (7.4.0 to 11.0.7). vite-plugin-env-runtime (libs/vite) asks ^10.0.1',
    exit: 'vite-plugin-env-runtime accepts minimatch >= 11.0.10 (GHSA-3924-r96c-gp9w: 11.0.6 to 11.0.9)',
  },
  'workbox-build/glob': {
    reason:
      'override: GHSA-3g3m-2fjr-6pw4 (9.0.0 to 13.0.6), GHSA-c6wh-w8c3-cv3g (<= 14.0.5). workbox-build 7.4.1 (vite-plugin-pwa) asks ^11.0.1',
    exit: 'workbox-build accepts glob >= 14.0.6',
  },
};

const SCOPE = '@lychen/';
const INSTALLED = new Set(['dependencies', 'devDependencies']);

// `<package>` or `<parent>/<package>`, each with its npm scope or none.
const RESOLUTION_KEY = /^(?:((?:@[^/@]+\/)?[^/@]+)\/)?((?:@[^/@]+\/)?[^/@]+)$/;

// The packages in the `catalog` of .yarnrc.yml: the keys of its indented lines. The file itself,
// as `yarn config get catalog` also merges the .yarnrc.yml of the parent directories (a worktree
// nested in another checkout).
function catalogPackages() {
  const yarnrc = readFileSync(join(__dirname, '.yarnrc.yml'), 'utf8');
  const [, entries = ''] = yarnrc.match(/^catalog:\n((?:(?: .*)?\n)*)/m) ?? [];
  return [...entries.matchAll(/^ +['"]?([^'"#:\s]+)['"]?:/gm)].map(([, name]) => name);
}

// What yarn.lock installs: each package's name, with the names of the packages it depends on
// (all its versions together). Walked from the workspaces, as Yarn.packages() returns nothing
// in Yarn 4.19.
function installedPackages(workspaces) {
  const installed = new Map();
  const seen = new Set();
  const queue = workspaces.map((workspace) => workspace.pkg);
  while (queue.length > 0) {
    const pkg = queue.pop();
    if (seen.has(pkg)) {
      continue;
    }
    seen.add(pkg);
    const dependencies = installed.get(pkg.ident) ?? new Set();
    for (const [name, dependency] of pkg.dependencies) {
      dependencies.add(name);
      queue.push(dependency);
    }
    installed.set(pkg.ident, dependencies);
  }
  return installed;
}

module.exports = {
  async constraints({ Yarn }) {
    const workspaces = Yarn.workspaces();
    const workspaceNames = new Set(workspaces.map((workspace) => workspace.ident));

    for (const workspace of workspaces) {
      workspace.set('private', true);
      if (workspace.cwd !== '.' && !workspace.ident?.startsWith(SCOPE)) {
        workspace.error(
          `is named ${workspace.ident ?? '(no name)'}: a workspace is named ${SCOPE}<name> (or is no workspace: check the globs of the root package.json)`,
        );
      }
    }

    // Who declares each external package, to find those that two or more workspaces share.
    const declaredBy = new Map();
    for (const dependency of Yarn.dependencies()) {
      if (workspaceNames.has(dependency.ident) || !INSTALLED.has(dependency.type)) {
        continue;
      }
      const cwds = declaredBy.get(dependency.ident) ?? new Set();
      cwds.add(dependency.workspace.cwd);
      declaredBy.set(dependency.ident, cwds);
    }

    for (const dependency of Yarn.dependencies()) {
      if (workspaceNames.has(dependency.ident)) {
        dependency.update('workspace:*');
        continue;
      }
      if (dependency.ident.startsWith(SCOPE)) {
        dependency.error(`${dependency.ident} is no workspace of the monorepo`);
        continue;
      }
      const cwds = [...(declaredBy.get(dependency.ident) ?? [])].sort();
      if (INSTALLED.has(dependency.type) && cwds.length >= 2 && dependency.range !== 'catalog:') {
        const some = cwds.length > 3 ? `${cwds.slice(0, 3).join(', ')}…` : cwds.join(', ');
        dependency.error(
          `${dependency.ident} is declared by ${cwds.length} workspaces (${some}): give it one range in the catalog of .yarnrc.yml and write "catalog:" in each`,
        );
      }
    }

    const root = Yarn.workspace({ cwd: '.' });
    const inCatalog = new Set(
      Yarn.dependencies()
        .filter((dependency) => dependency.range === 'catalog:')
        .map((dependency) => dependency.ident),
    );
    for (const name of catalogPackages()) {
      if (!inCatalog.has(name)) {
        root.error(`no workspace declares ${name} as "catalog:": remove it from .yarnrc.yml`);
      }
    }

    const installed = installedPackages(workspaces);
    const resolutions = Object.keys(root.manifest.resolutions ?? {});
    for (const key of resolutions) {
      if (!(key in RESOLUTIONS)) {
        root.error(
          `resolution ${key} is not recorded: add it to RESOLUTIONS in yarn.config.cjs, with its reason and when it goes`,
        );
      }
      const [, parent, name] = key.match(RESOLUTION_KEY) ?? [];
      if (!name) {
        root.error(`resolution ${key} is neither <package> nor <parent>/<package>`);
      } else if (parent ? !installed.get(parent)?.has(name) : !installed.has(name)) {
        const why = parent ? `no ${parent} depending on ${name}` : `no ${name}`;
        root.error(
          `resolution ${key} applies to nothing (yarn.lock has ${why}): remove it from package.json, and its record from yarn.config.cjs`,
        );
      }
    }
    for (const key of Object.keys(RESOLUTIONS)) {
      if (!resolutions.includes(key)) {
        root.error(
          `RESOLUTIONS in yarn.config.cjs records ${key}, which package.json no longer has`,
        );
      }
    }
  },
};
