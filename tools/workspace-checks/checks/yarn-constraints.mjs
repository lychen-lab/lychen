// The conventions of the workspaces' package.json files are Yarn constraints, in the root
// yarn.config.cjs: every workspace is private and named @lychen/*, a dependency on another
// workspace is `workspace:*`, an external package that two or more workspaces declare is
// `catalog:` (its range is in the catalog of .yarnrc.yml), every catalog entry is used, and every
// root resolution is recorded with its reason and still applies to something in yarn.lock. This
// check runs `yarn constraints` and returns its errors, so that the QG's Lint job enforces them
// with no step of its own. `yarn constraints --fix` fixes the ones marked fixable; it reads the
// installed project, so run `yarn install` first.

import { spawnSync } from 'node:child_process';

export const description =
  'Every package.json follows yarn.config.cjs (private, @lychen/* names, workspace:*, catalog:, recorded resolutions)';

// `yarn constraints --json` prints one tree per workspace with errors:
// {"value": "<workspace locator>", "children": [{"value": "<error>", "children": []}]}.
function flatten(node, prefix) {
  const label = prefix ? `${prefix}: ${node.value}` : node.value;
  const children = node.children ?? [];
  return children.length === 0 ? [label] : children.flatMap((child) => flatten(child, label));
}

export default async function check({ root }) {
  const result = spawnSync('yarn', ['constraints', '--json'], {
    cwd: root,
    encoding: 'utf8',
    maxBuffer: 1 << 26,
  });
  if (result.error) {
    return [`could not run yarn constraints: ${result.error.message}`];
  }
  if (result.status === 0) {
    return [];
  }

  const errors = result.stdout
    .split('\n')
    .filter((line) => line.startsWith('{'))
    .flatMap((line) => flatten(JSON.parse(line)));
  if (errors.length > 0) {
    return errors.map((error) => `${error} (yarn constraints, yarn.config.cjs)`);
  }
  // No error tree: Yarn itself failed, e.g. on a package.json changed since the last install.
  const output = `${result.stdout}\n${result.stderr}`.trim().split('\n').slice(0, 5).join(' / ');
  return [`yarn constraints failed (exit ${result.status}; run yarn install first?): ${output}`];
}
