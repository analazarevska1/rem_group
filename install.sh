#!/usr/bin/env bash
# Creates a fresh Laravel app and puts the REM Group project files on top of it.
# Usage: bash install.sh [folder-name]
set -euo pipefail

APP="${1:-rem-group}"
HERE="$(cd "$(dirname "$0")" && pwd)"

if ! command -v composer >/dev/null 2>&1; then
    echo "Composer is not installed. Get it from https://getcomposer.org and run this again." >&2
    exit 1
fi

if [ -e "$HERE/$APP" ]; then
    echo "Folder '$APP' already exists here. Pick another name: bash install.sh my-name" >&2
    exit 1
fi

cd "$HERE"
composer create-project laravel/laravel "$APP" --no-interaction

# Copy our files over the new app (this replaces routes/web.php on purpose).
cp -R "$HERE/overlay/." "$HERE/$APP/"

cd "$HERE/$APP"
php artisan config:clear >/dev/null 2>&1 || true

echo ""
echo "Done. Next:"
echo "  cd $APP"
echo "  php artisan serve"
echo "Then open http://127.0.0.1:8000"
