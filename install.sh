#!/usr/bin/env bash
# OfficeManager installer: creates a fresh Laravel app and copies this project's files into it.
# Usage:  bash install.sh my-app
set -e
APP="${1:-bvinfy-app}"
HERE="$(cd "$(dirname "$0")" && pwd)"
command -v composer >/dev/null || { echo "Composer is required: https://getcomposer.org"; exit 1; }
composer create-project laravel/laravel "$APP"
for d in app config database public resources routes; do cp -R "$HERE/$d/." "$APP/$d/"; done
cd "$APP"
php artisan migrate --seed --force
echo ""
echo "Done. Start the server:  cd $APP && php artisan serve"
echo "Open http://127.0.0.1:8000   Login: admin@bvinfy.com / Admin@12345"
