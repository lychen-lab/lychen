// Deploy | Staging builds and deploys the affected projects (`docker`, `dokploy`): those changed,
// and those that depend on one, recursively. moon also turns a dependency on another project's
// task into a project dependency: an API's local `dev` starting common-mailpit:up made it depend
// on common-mailpit, so a change to mailpit rebuilt and redeployed every API. The CI's affected
// projects (.github/actions/moon-affected-projects-list/ci-affected.jq) therefore skip a
// dependency whose task dependencies all target tasks with `runInCI: false`.
//
// This check keeps that rule meaningful. From each built or deployed project, it follows every
// dependency CI counts, judged as ci-affected.jq does, through the build inputs (`library` and
// `configuration` projects), and fails on any other project reached: a local service
// (common-mailpit, common-mco, common-network), a test suite, a tool or another application,
// whose change would rebuild or redeploy it. Such a project may be reached only through tasks
// with `runInCI: false`, as tag-compose-local.yml's `up`, or through an edge EXEMPT lists.
import { execFileSync } from 'node:child_process';

export const description =
  'Built and deployed projects reach a local service or another application only through tasks that never run in CI';

// The tags of the projects Deploy | Staging builds (docker) or deploys (dokploy).
const DELIVERED = ['docker', 'dokploy'];
// The layers whose projects may end up in an image or a deployment.
const BUILD_INPUTS = ['library', 'configuration'];

// Edges that CI follows on purpose, each with its reason: the dependency of a project tagged
// `tag` on another project, through that project's `task` only. An entry that matches no edge is
// an error too, so that no exemption outlives the edge it was written for.
const EXEMPT = [
  // An SDK is generated from its API's spec: its generate-api depends on <api>:export-openapi,
  // which runs in CI, and openapi-sdk-sync.yml picks the SDKs to check through that edge. A change
  // to an API therefore still rebuilds and redeploys the projects using its SDK, which
  // docs/decouple-apis-from-frontends.md means to stop: removing the edge needs its own change.
  { tag: 'api-sdk', task: 'export-openapi' },
];

function moon(root, args) {
  return JSON.parse(
    execFileSync('moon', args, {
      cwd: root,
      encoding: 'utf8',
      maxBuffer: 1 << 28,
      stdio: ['ignore', 'pipe', 'pipe'],
    }),
  );
}

function projectOf(target) {
  return target.slice(0, target.indexOf(':'));
}

export default async function check({ root }) {
  // moon 2 prints a query as JSON whatever the terminal: it has no --json flag.
  const { projects } = moon(root, ['query', 'projects']);
  // Every task with its options and deps, internal ones included (moon query hides them).
  const tasks = Object.values(moon(root, ['task-graph', '--json']).data);
  const byId = new Map(projects.map((project) => [project.id, project]));
  const runInCI = new Map(tasks.map((task) => [task.target, task.options?.runInCI]));
  // `<project>` → `<dependency>` → the dependency's tasks that the project's tasks depend on.
  const taskDeps = new Map();
  for (const { target, deps } of tasks) {
    const from = projectOf(target);
    for (const { target: dependency } of deps ?? []) {
      const to = projectOf(dependency);
      if (to !== from) {
        const byDependency = taskDeps.get(from) ?? new Map();
        const targets = byDependency.get(to) ?? new Set();
        taskDeps.set(from, byDependency.set(to, targets.add(dependency)));
      }
    }
  }

  // Why CI follows `from`'s dependency on `to`, as ci-affected.jq judges it: nothing when every
  // task dependency it comes from targets a task with `runInCI: false`. moon's `via` names only
  // the first of them, so all are read from the task graph.
  function ciReasons(from, { id: to, source: kind, via }) {
    if (!via) {
      return [
        kind === 'explicit' ? `dependsOn in ${byId.get(from).source}/moon.yml` : 'package.json',
      ];
    }
    const targets = [...(taskDeps.get(from)?.get(to) ?? [])];
    if (targets.length === 0) {
      return [via];
    }
    return targets
      .filter((target) => runInCI.get(target) !== false)
      .map((target) => `task ${target}`);
  }

  const used = new Set();
  function exemption(from, to, reasons) {
    const tags = byId.get(from)?.config?.tags ?? [];
    return EXEMPT.find(
      ({ tag, task }) =>
        tags.includes(tag) && reasons.every((reason) => reason === `task ${to}:${task}`),
    );
  }

  const errors = [];
  for (const project of [...projects].sort((a, b) => a.id.localeCompare(b.id))) {
    const tags = (project.config?.tags ?? []).filter((tag) => DELIVERED.includes(tag));
    if (tags.length === 0) {
      continue;
    }
    const effect = tags.includes('dokploy') ? 'redeploy' : 'rebuild';
    // Breadth first, so that an error names the shortest path.
    const reached = new Set([project.id]);
    const queue = [{ id: project.id, path: [] }];
    while (queue.length > 0) {
      const { id: from, path } = queue.shift();
      for (const dependency of byId.get(from)?.dependencies ?? []) {
        const to = dependency.id;
        const reasons = ciReasons(from, dependency);
        if (reached.has(to) || reasons.length === 0) {
          continue;
        }
        const exempt = exemption(from, to, reasons);
        if (exempt) {
          used.add(exempt);
          continue;
        }
        reached.add(to);
        const steps = [...path, `${from} → ${to} (${reasons.join(', ')})`];
        const layer = byId.get(to)?.layer;
        if (BUILD_INPUTS.includes(layer)) {
          queue.push({ id: to, path: steps });
          continue;
        }
        errors.push(
          `${project.id} (${tags.join(', ')}) reaches ${to} (layer ${layer}) through ${steps.join(', ')}, which CI follows: a change to ${to} would ${effect} ${project.id}. Give a local-only dependency's task \`runInCI: false\` (as tag-compose-local.yml's up); a build input is a library or configuration project.`,
        );
      }
    }
  }

  for (const entry of EXEMPT) {
    if (!used.has(entry)) {
      errors.push(
        `EXEMPT lists the dependencies of the projects tagged ${entry.tag} through a task ${entry.task}, which no built or deployed project reaches: remove the entry.`,
      );
    }
  }

  return errors;
}
