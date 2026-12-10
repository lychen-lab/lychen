#!/usr/bin/env bash
# JanePHP, the generator of the PHP SDKs (libs/php/<api>-api-sdk), from its own
# image (libs/php/api-sdk-config/Dockerfile: the official PHP image with the
# generator its composer.lock pins). It needs Docker, not PHP on the host, as
# PHPStan (.moon/scripts/phpstan.sh). The SDKs' generate-api and
# generate-api-from-url tasks (.moon/tasks/php-api-sdk.yml) run it from the
# SDK's root. Takes the arguments of jane-openapi itself, plus one of its own:
#
#   --input <path or URL>  the spec to generate from instead of the one the
#                          SDK's jane-openapi.php names, as `openapi-ts --input`
#                          does for the TypeScript SDKs. A URL is fetched here,
#                          on the host, so that it may be a local stack's.
#
# The image is built on first use, and again when its Dockerfile or composer.lock
# changes (its tag is a hash of both), replacing the previous build. Nothing stays
# running: each call is a `docker run --rm`.
set -euo pipefail

root="$(cd "$(dirname "${BASH_SOURCE[0]}")/../.." && pwd)"
config="$root/libs/php/api-sdk-config"

if ! command -v docker >/dev/null 2>&1; then
  echo "jane-openapi not run: docker is not in PATH. The PHP SDKs' generator" \
    "runs from a Docker image: install Docker." >&2
  exit 1
fi

# The image, rebuilt when its inputs change. sha256sum is coreutils' (Linux),
# shasum is macOS's.
sha256() {
  if command -v sha256sum >/dev/null 2>&1; then
    sha256sum
  else
    shasum -a 256
  fi
}
hash="$(cat "$config/Dockerfile" "$config/composer.lock" | sha256 | cut -c1-12)"
image="lychen-local/jane-openapi:$hash"
if ! docker image inspect "$image" >/dev/null 2>&1; then
  # BuildKit, which the Dockerfile's RUN --mount needs: the default since
  # Docker 23, not on every Linux.
  DOCKER_BUILDKIT=1 docker build --quiet --tag "$image" "$config" >&2
  docker images --filter reference=lychen-local/jane-openapi --format '{{.Repository}}:{{.Tag}}' \
    | grep -v -x -F "$image" | xargs -r docker rmi >/dev/null 2>&1 || true
fi

# --input is this script's: it becomes API_SDK_INPUT, which defineApiSdkConfig
# reads in place of the configured input. The rest goes to jane-openapi.
args=()
input=''
while [[ $# -gt 0 ]]; do
  case "$1" in
    --input)
      if [[ $# -lt 2 ]]; then
        echo "jane-openapi not run: --input needs a path or a URL, e.g." \
          "moon run lychen-php-tera-api-sdk:generate-api-from-url -- https://<host>/api/docs.jsonopenapi" >&2
        exit 1
      fi
      input="$2"
      shift 2
      ;;
    --input=*)
      input="${1#*=}"
      shift
      ;;
    *)
      args+=("$1")
      shift
      ;;
  esac
done

env=()
if [[ -n "$input" ]]; then
  case "$input" in
    http://* | https://*)
      # The container has no network: the spec is fetched here, into the
      # repository, which the container sees.
      mkdir -p "$root/.moon/cache/jane-openapi"
      file="$(mktemp "$root/.moon/cache/jane-openapi/spec.XXXXXX")"
      trap 'rm -f "$file"' EXIT
      curl --fail --silent --show-error --location --output "$file" "$input"
      input="$file"
      ;;
    /*) ;;
    *) input="$PWD/$input" ;;
  esac
  case "$input" in
    "$root"/*) ;;
    *)
      echo "jane-openapi not run: $input is outside the repository, the only" \
        "directory the container sees." >&2
      exit 1
      ;;
  esac
  env=(--env "API_SDK_INPUT=$input")
fi

# Only with a terminal: --tty merges stderr into stdout.
tty=()
if [[ -t 1 ]]; then
  tty=(--tty)
fi

# The repository is mounted at its own path, so every path (the SDK's
# configuration, its spec, generated/) means the same in the container. The
# files are written as the caller, not root (Linux). No network: the spec is a
# file of the repository.
# ${tty[@]+...}: macOS's bash 3.2 treats an empty array as unbound under set -u.
docker run --rm ${tty[@]+"${tty[@]}"} \
  --user "$(id -u):$(id -g)" \
  --network none \
  --volume "$root:$root" \
  --workdir "$PWD" \
  ${env[@]+"${env[@]}"} \
  "$image" ${args[@]+"${args[@]}"}
