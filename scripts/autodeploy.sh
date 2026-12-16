#!/bin/bash
set -euo pipefail

PHP="/usr/local/bin/php"
APP_DIR="$HOME/ritnova"
TAG_FILE="$APP_DIR/.deployed_tag"
LOCK_DIR="$HOME/.ritnova-autodeploy.lock"
LOG_FILE="$HOME/ritnova-autodeploy.log"

if ! mkdir "$LOCK_DIR" 2>/dev/null; then
    exit 0
fi
trap 'rmdir "$LOCK_DIR" 2>/dev/null || true' EXIT

LATEST_TAG=$(curl -fsSL -H "User-Agent: ritnova-autodeploy" \
    "https://api.github.com/repos/NahwaKakaa/ritnova-web/releases/latest" \
    | "$PHP" -r '$d = json_decode(stream_get_contents(STDIN), true); echo $d["tag_name"] ?? "";')

if [ -z "$LATEST_TAG" ]; then
    exit 0
fi

CURRENT_TAG=""
if [ -f "$TAG_FILE" ]; then
    CURRENT_TAG=$(cat "$TAG_FILE")
fi

if [ "$LATEST_TAG" = "$CURRENT_TAG" ]; then
    exit 0
fi

echo "[$(date '+%Y-%m-%d %H:%M:%S')] Deploying $LATEST_TAG (prev: ${CURRENT_TAG:-none})" >> "$LOG_FILE"

ZIP_FILE="$HOME/rit-$LATEST_TAG.zip"
curl -fsSL -o "$ZIP_FILE" "https://github.com/NahwaKakaa/ritnova-web/releases/download/$LATEST_TAG/ritnova-deploy.zip"

cd "$APP_DIR"
"$PHP" artisan ritnova:backup >> "$LOG_FILE" 2>&1

trap 'cd "$APP_DIR" && "$PHP" artisan up >/dev/null 2>&1 || true; rm -f "$ZIP_FILE"; rmdir "$LOCK_DIR" 2>/dev/null || true' EXIT

"$PHP" artisan down >> "$LOG_FILE" 2>&1
unzip -oq "$ZIP_FILE" -x '.env*' 'storage/*'
rm -f "$ZIP_FILE"

"$PHP" artisan migrate --force >> "$LOG_FILE" 2>&1
"$PHP" artisan optimize:clear >> "$LOG_FILE" 2>&1
"$PHP" artisan config:cache >> "$LOG_FILE" 2>&1
"$PHP" artisan route:cache >> "$LOG_FILE" 2>&1
"$PHP" artisan view:cache >> "$LOG_FILE" 2>&1
"$PHP" artisan up >> "$LOG_FILE" 2>&1
"$PHP" artisan ritnova:check >> "$LOG_FILE" 2>&1

echo "$LATEST_TAG" > "$TAG_FILE"
echo "[$(date '+%Y-%m-%d %H:%M:%S')] Deployed $LATEST_TAG OK" >> "$LOG_FILE"
