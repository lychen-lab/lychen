#!/usr/bin/env bash
# `docker buildx build` of a project's image, with the project's Dockerfile: the
# one at the root of its build context when it has one, else the one its stack
# shares (SHARED_DOCKERFILE, e.g. libs/docker/symfony/Dockerfile for the Symfony
# APIs). A project overrides the shared Dockerfile only by having its own.
#
# The shared Dockerfile's directory is passed as the build context named after
# its moon project (libs/docker/<name> -> `docker-<name>`, e.g. docker-frontend),
# which it copies its other files from (COPY --from=docker-frontend
# entrypoint.sh). A project's own Dockerfile may copy them from there too.
#
# The Caddy configuration its stack shares (SHARED_CADDY_CONFIG, e.g.
# libs/caddy/symfony) is passed as the `caddy-config` build context, which the
# shared Dockerfiles copy from (COPY --from=caddy-config). A project adds to it or
# replaces it from its own build context: see libs/caddy/README.md.
#
# Any other build context the stack's Dockerfile copies from is set as an
# environment variable BUILD_CONTEXT_<NAME>, its directory as the value: the
# context is named after it, lowercased, `_` read as `-`
# (BUILD_CONTEXT_PHPSTAN_TOOLS -> phpstan-tools). E.g. the Symfony APIs'
# packages, phpstan-tools and events (the event examples the test stage copies,
# libs/events/README.md), in .moon/tasks/tag-symfony.yml.
#
# Takes the arguments of `docker buildx build`, the build context first.
#
# A push (docker-push) happens only with IMAGE_PUSH=true, which only the
# delivery workflow sets (deploy.yml): `moon ci` also runs the dependents of the
# tasks it runs, so the QG's Build job runs a frontend's docker-push after its
# build. Pushed, a pull request's image would replace :latest, which a release
# promotes to production. Without IMAGE_PUSH, a push builds nothing and succeeds.
set -euo pipefail

context="${1:?usage: docker-buildx.sh <build context> [buildx build options...]}"

# Whether the options push the image: --push, or an --output (-o) of type
# registry or with push=true. --cache-to only exports the layer cache, to its
# own tag.
pushes_image() {
  local option output=false
  for option in "$@"; do
    case "$option" in
      --push) return 0 ;;
      --output | -o) output=true; continue ;;
      --output=*) option="${option#--output=}"; output=true ;;
      -o*) option="${option#-o}"; option="${option#=}"; output=true ;;
    esac
    if [[ $output == true && ($option == *type=registry* || $option == *push=true*) ]]; then
      return 0
    fi
    output=false
  done
  return 1
}

if pushes_image "$@" && [[ "${IMAGE_PUSH:-}" != "true" ]]; then
  echo "docker-buildx.sh: not pushed, IMAGE_PUSH is not true (only deploy.yml pushes images)" >&2
  exit 0
fi

if [[ -f "$context/Dockerfile" ]]; then
  dockerfile="$context/Dockerfile"
elif [[ -n "${SHARED_DOCKERFILE:-}" ]]; then
  dockerfile="$SHARED_DOCKERFILE"
else
  echo "docker-buildx.sh: no Dockerfile in $context, and no SHARED_DOCKERFILE for its stack" >&2
  exit 1
fi

options=(--file "$dockerfile")
shared_context=""
if [[ -n "${SHARED_DOCKERFILE:-}" ]]; then
  shared_dir="$(dirname "$SHARED_DOCKERFILE")"
  shared_context="docker-$(basename "$shared_dir")=$shared_dir"
  options+=(--build-context "$shared_context")
fi
if [[ -n "${SHARED_CADDY_CONFIG:-}" ]]; then
  options+=(--build-context "caddy-config=$SHARED_CADDY_CONFIG")
fi
other_contexts=""
# ${!prefix@}: the names of the variables that start with it (bash 3.2 too).
for variable in ${!BUILD_CONTEXT_@}; do
  name="$(echo "${variable#BUILD_CONTEXT_}" | tr '[:upper:]_' '[:lower:]-')"
  options+=(--build-context "$name=${!variable}")
  other_contexts+=", $name: ${!variable}"
done

echo "Dockerfile: $dockerfile${shared_context:+, shared context: $shared_context}${SHARED_CADDY_CONFIG:+, Caddy config: $SHARED_CADDY_CONFIG}$other_contexts" >&2
exec docker buildx build "${options[@]}" "$@"
