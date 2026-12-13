#!/usr/bin/env bash
# Known vulnerabilities in the locked Composer dependencies of the project the
# caller works in (moon: the project's root), from Composer's official image:
# it needs Docker, not PHP on the host, nor the API's container (nor, in CI,
# its test image). The Symfony APIs' audit task (.moon/tasks/tag-symfony.yml)
# runs it. Takes more options of `composer audit` (--format=json, --no-dev...).
#
# --locked reads composer.json and composer.lock only: no vendor/, no install,
# and not the lychen/* path packages (../packages), so only the project's
# directory is mounted, read-only. The advisories come from Packagist: the
# check needs the network, and fails when Packagist can't be reached.
set -euo pipefail

# The one Composer version of the audit: bumping it here bumps every project.
image='composer:2.11.2'

# Only with a terminal, for colours: --tty merges stderr into stdout.
tty=()
if [[ -t 1 ]]; then
  tty=(--tty)
fi

# --abandoned=report: an abandoned package is listed but does not fail the
# check (Composer fails on it by default), which stays about vulnerabilities.
# --no-plugins: a dev install's vendor/ holds Flex and the runtime plugin,
# which the audit has no use for.
# ${tty[@]+...}: macOS's bash 3.2 treats an empty array as unbound under set -u.
exec docker run --rm ${tty[@]+"${tty[@]}"} \
  --user "$(id -u):$(id -g)" \
  --volume "$PWD:/app:ro" \
  --workdir /app \
  "$image" composer audit --locked --abandoned=report --no-plugins --no-interaction "$@"
