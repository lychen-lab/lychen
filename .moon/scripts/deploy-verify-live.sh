#!/usr/bin/env bash
#
# Wait until a project just deployed serves the expected commit at /version.txt.
#
# Dokploy only queues a deploy, so a green deploy call proves nothing: a failed
# pull or a crashing container leaves the old version running. Every image we
# build serves the commit it was built from at /version.txt (the GIT_SHA build
# arg): poll it for up to 10 minutes, and fail if that commit never answers.
#
# The URL comes from the <PROJECT>_URL variable of the GitHub environment the
# project was deployed to, named like its <PROJECT>_DOKPLOY_ID secret (e.g.
# ESPACE_APP_URL=https://staging.espace.lychen.org). A project without one is
# deployed but not verified, and a warning says so.
#
# Used by deploy.yml (staging) and deploy-prod.yml (production).
#
# Required env:
#   PROJECT      the moon project id
#   EXPECTED     the commit /version.txt must serve
#   ENVIRONMENT  the GitHub environment deployed to, for the messages
#   VARS         the workflow's `vars` context, as JSON
# Optional env:
#   ATTEMPTS, INTERVAL  how many polls, how many seconds apart (default 40 × 15 s)
set -euo pipefail

: "${PROJECT:?PROJECT is required}"
: "${EXPECTED:?EXPECTED is required}"
: "${ENVIRONMENT:?ENVIRONMENT is required}"
: "${VARS:?VARS is required}"
ATTEMPTS="${ATTEMPTS:-40}"
INTERVAL="${INTERVAL:-15}"

URL_VAR="$(echo "$PROJECT" | tr '[:lower:]-' '[:upper:]_')_URL"
URL=$(jq -r --arg key "$URL_VAR" '.[$key] // empty' <<< "$VARS")
if [[ -z "$URL" ]]; then
  echo "::warning title=Deploy not verified::Set the $URL_VAR variable in the $ENVIRONMENT environment to check that $PROJECT really serves $EXPECTED."
  exit 0
fi

SERVED=''
for attempt in $(seq 1 "$ATTEMPTS"); do
  SERVED=$(curl -fsS --max-time 10 "${URL%/}/version.txt?attempt=$attempt-$(date +%s)" 2> /dev/null | tr -d '[:space:]' || true)
  if [[ "$SERVED" == "$EXPECTED" ]]; then
    echo "$PROJECT serves $EXPECTED at $URL"
    exit 0
  fi
  sleep "$INTERVAL"
done
echo "::error title=Deploy not live::After $((ATTEMPTS * INTERVAL / 60)) minutes ${URL%/}/version.txt still serves '${SERVED:-nothing}', expected $EXPECTED. Check the deployment logs of $PROJECT in Dokploy."
exit 1
