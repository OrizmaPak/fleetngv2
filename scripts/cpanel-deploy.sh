#!/bin/sh
set -eu

source_dir=$(CDPATH= cd -- "$(dirname -- "$0")/.." && pwd -P)
deploy_dir=/home/nglohitech/public_html/fleetngv2
runtime_archive=/home/nglohitech/public_html/fleetngv2.zip
umask 077

mkdir -p "$deploy_dir"

# cPanel may check out Git directly into the live folder or into a separate clone.
if [ "$source_dir" != "$deploy_dir" ]; then
    for item in app bootstrap config database docs Modules public resources routes scripts tests artisan composer.json composer.lock package.json package-lock.json .env.example; do
        cp -R "$source_dir/$item" "$deploy_dir/"
    done
fi

# Production configuration and Composer dependencies live in the server archive.
# Preserve an existing .env, including any newer tracking credentials.
if [ ! -s "$deploy_dir/.env" ] || [ ! -f "$deploy_dir/vendor/autoload.php" ]; then
    if [ ! -f "$runtime_archive" ]; then
        echo "Missing FleetNG runtime archive: $runtime_archive" >&2
        exit 1
    fi
    command -v unzip >/dev/null 2>&1 || { echo 'unzip is required to restore FleetNG runtime files' >&2; exit 1; }
fi

if [ ! -s "$deploy_dir/.env" ]; then
    env_tmp="$deploy_dir/.env.restore.$$"
    trap 'rm -f "$env_tmp"' EXIT HUP INT TERM
    unzip -p "$runtime_archive" fleetngv2/.env > "$env_tmp"
    test -s "$env_tmp"
    mv "$env_tmp" "$deploy_dir/.env"
    trap - EXIT HUP INT TERM
fi

if [ ! -f "$deploy_dir/vendor/autoload.php" ]; then
    restore_dir="$deploy_dir/.vendor-restore.$$"
    trap 'rm -rf "$restore_dir"' EXIT HUP INT TERM
    mkdir -p "$restore_dir"
    unzip -q "$runtime_archive" 'fleetngv2/vendor/*' -d "$restore_dir"
    test -f "$restore_dir/fleetngv2/vendor/autoload.php"
    mv "$restore_dir/fleetngv2/vendor" "$deploy_dir/vendor"
    rm -rf "$restore_dir"
    trap - EXIT HUP INT TERM
fi

cd "$deploy_dir"
mkdir -p bootstrap/cache storage/framework/cache storage/framework/sessions storage/framework/views
php artisan optimize:clear
php artisan migrate --force
