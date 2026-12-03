#!/usr/bin/env bash
# An API's export-openapi task: exports its OpenAPI spec to openapi_docs.json, at
# the root of the API, from which the task runs.
#
# The spec is written in the container, outside any mount, then copied out of it.
# Nothing else brings it out everywhere: only the dev container mounts the
# sources (compose.override.yml), so with compose.yml alone, as in CI, a file
# written to /app is lost with the container. A bind mount in compose.yml would
# hide the image's files from a Docker daemon that does not see the checkout
# (Docker-in-Docker), where `docker cp` still works. And the image's entrypoint
# prints its own lines (database, migrations, cache) on stdout, which is
# therefore not the spec alone.
set -euo pipefail

project="${1:?usage: export-openapi.sh <compose project, e.g. espace-api>}"
container="$project-export-openapi-$$"
spec=/tmp/openapi_docs.json

# In place of `run --rm`, which would remove the container before the copy.
# --volumes: as --rm does, with its anonymous volumes (the dev image's /app/var).
trap 'docker rm --force --volumes "$container" >/dev/null 2>&1 || true' EXIT

# The default OpenAPI version (3.2). Do not pass --spec-version=3.0.0:
# API Platform's 3.0 compatibility path drops the operations' serializer
# groups, so every operation of a resource collapses into a single schema
# and the generated SDKs lose fields (e.g. a collection's `state`).
docker compose -p "$project" run --name "$container" api \
  bin/console api:openapi:export --output="$spec"
docker cp "$container:$spec" openapi_docs.json
# docker cp keeps the mode of the container's file: 666, as Symfony clears the
# umask in debug.
chmod 644 openapi_docs.json
