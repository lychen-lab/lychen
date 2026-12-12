// What deploys a project is spread over its tags (`docker` builds its image,
// `dokploy` deploys it, `version` gives it a release tag), the projects its image
// is built from, and its compose id secret, named literally in both deploy
// workflows. Each one missing breaks a deploy without any error before it runs:
//
// - `docker` + `dokploy` without `version`: release.yml never promotes its
//   `:vX.Y.Z`, which deploy-prod.yml pins production to.
// - `version` without `docker`: release.yml's image-promote re-tags a `:latest`
//   that no build pushes, and the release fails.
// - an image without one of its sources in `dependsOn`: a change to that source
//   rebuilds and redeploys nothing.
// - a `<PROJECT>_DOKPLOY_ID` missing from a deploy workflow: that project's deploy
//   job fails. One named for a project without the tag is a leftover.
//
// `version` without `dokploy` passes: a release may tag an image that Dokploy
// does not deploy (tag-version.yml keeps releases apart from deploys).

import { execFileSync } from 'node:child_process';
import { readdir, readFile } from 'node:fs/promises';
import { join } from 'node:path';

export const description =
  'Deployed projects carry the tags, image sources and Dokploy secrets their deploy needs';

// The workflows that deploy every `dokploy` project.
const DEPLOY_WORKFLOWS = ['deploy.yml', 'deploy-prod.yml'];

// The projects a `docker` project's image is built from, by its kind (tag): the
// shared Dockerfile and Caddyfile of its stack, each with the build context the
// image reads it from (.moon/scripts/docker-buildx.sh, libs/caddy/README.md). A
// project with its own Dockerfile at its root is built from it instead, so it
// needs a shared source only if it reads its context (`COPY --from=caddy-config`,
// `RUN --mount=…,from=docker-frontend`).
const IMAGE_SOURCES = {
  pwa: { 'docker-frontend': 'docker-frontend', 'caddy-pwa': 'caddy-config' },
  ssg: { 'docker-frontend': 'docker-frontend', 'caddy-ssg': 'caddy-config' },
  symfony: { 'docker-symfony': 'docker-symfony', 'caddy-symfony': 'caddy-config' },
};

function run(root, command, args) {
  return execFileSync(command, args, {
    cwd: root,
    encoding: 'utf8',
    maxBuffer: 1 << 28,
    stdio: ['ignore', 'pipe', 'pipe'],
  });
}

// The compose id secret of a project, derived as the deploy workflows do:
// `tr '[:lower:]-' '[:upper:]_'` on its moon id, then `_DOKPLOY_ID`.
function dokploySecret(id) {
  return `${id.replace(/[a-z]/g, (letter) => letter.toUpperCase()).replaceAll('-', '_')}_DOKPLOY_ID`;
}

function escapeRegExp(text) {
  return text.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
}

export default async function check({ root }) {
  // moon 2 prints JSON whatever the terminal: it has no --json flag.
  const { projects } = JSON.parse(run(root, 'moon', ['query', 'projects']));
  projects.sort((a, b) => a.id.localeCompare(b.id));
  // The Dockerfiles in git, as CI sees them: not an untracked copy of the shared
  // one that a local docker-build may leave in a project's root.
  const dockerfiles = new Set(
    run(root, 'git', ['ls-files', '-z', '--', '*Dockerfile']).split('\0').filter(Boolean),
  );

  const errors = [];
  const ids = new Set(projects.map(({ id }) => id));
  for (const source of new Set(Object.values(IMAGE_SOURCES).flatMap(Object.keys))) {
    if (!ids.has(source)) {
      errors.push(`${source} is not a project: update IMAGE_SOURCES in this check`);
    }
  }

  const dokploy = [];
  for (const { id, source, config, dependencies } of projects) {
    const tags = new Set(config?.tags ?? []);
    const dependsOn = new Set((dependencies ?? []).map((dependency) => dependency.id));

    if (tags.has('dokploy')) {
      dokploy.push(id);
      if (tags.has('docker') && !tags.has('version')) {
        errors.push(
          `${id} is tagged docker and dokploy but not version: release.yml would not promote the :vX.Y.Z that deploy-prod.yml pins production to`,
        );
      }
    }

    if (tags.has('version') && !tags.has('docker')) {
      errors.push(
        `${id} is tagged version but not docker: release.yml's image-promote would re-tag a :latest image that no build pushes`,
      );
    }

    if (tags.has('docker')) {
      const ownDockerfile = `${source}/Dockerfile`;
      const own = dockerfiles.has(ownDockerfile)
        ? await readFile(join(root, ownDockerfile), 'utf8')
        : undefined;
      for (const [kind, sources] of Object.entries(IMAGE_SOURCES)) {
        if (!tags.has(kind)) {
          continue;
        }
        for (const [dependency, context] of Object.entries(sources)) {
          // `from=<context>` as a whole word: not caddy-config-old.
          const reads = new RegExp(`(?:--|[,=])from=${escapeRegExp(context)}(?![\\w.-])`);
          if (own !== undefined && !reads.test(own)) {
            continue;
          }
          if (ids.has(dependency) && !dependsOn.has(dependency)) {
            errors.push(
              `${id} (docker, ${kind}) does not depend on ${dependency}: add it to dependsOn in ${source}/moon.yml, so that a change to it rebuilds and redeploys the image`,
            );
          }
        }
      }
    }
  }

  const workflowsDir = join(root, '.github/workflows');
  const workflows = (await readdir(workflowsDir)).filter((file) => /\.ya?ml$/.test(file)).sort();
  const secrets = new Map(dokploy.map((id) => [dokploySecret(id), id]));

  for (const file of DEPLOY_WORKFLOWS) {
    if (!workflows.includes(file)) {
      errors.push(
        `.github/workflows/${file} does not exist: update DEPLOY_WORKFLOWS in this check`,
      );
      continue;
    }
    const text = await readFile(join(workflowsDir, file), 'utf8');
    for (const [secret, id] of secrets) {
      // `NAME: ${{ secrets.NAME }}`: the step reads it as $NAME (`${!SECRET_NAME}`).
      const name = escapeRegExp(secret);
      const binding = new RegExp(
        `^\\s*${name}:\\s*(['"]?)\\$\\{\\{\\s*secrets\\.${name}\\s*\\}\\}\\1\\s*$`,
        'm',
      );
      if (!binding.test(text)) {
        errors.push(
          `.github/workflows/${file} does not name ${secret} (${id} is tagged dokploy): add \`${secret}: \${{ secrets.${secret} }}\` to the env of the step that reads the compose id`,
        );
      }
    }
  }

  for (const file of workflows) {
    const text = await readFile(join(workflowsDir, file), 'utf8');
    const named = new Set(
      Array.from(text.matchAll(/\bsecrets\.([A-Za-z0-9_]+_DOKPLOY_ID)\b/g), ([, secret]) => secret),
    );
    for (const secret of named) {
      if (!secrets.has(secret)) {
        errors.push(
          `.github/workflows/${file} names ${secret}, which is no project's: its project is not tagged dokploy (or is gone)`,
        );
      }
    }
  }

  return errors;
}
