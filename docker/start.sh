#!/usr/bin/env bash
set -euo pipefail

as_web_user() {
    setpriv --reuid=www-data --regid=www-data --init-groups "$@"
}

as_web_user php artisan db:seed --class=RoleSeeder --force

apache_pid=
worker_pid=
stop_processes() {
    if [[ -n "$apache_pid" ]]; then
        kill -TERM "$apache_pid" 2>/dev/null || true
    fi
    if [[ -n "$worker_pid" ]]; then
        kill -TERM "$worker_pid" 2>/dev/null || true
    fi
    wait || true
}
trap stop_processes EXIT
trap 'exit 130' INT
trap 'exit 143' TERM

apache2-foreground &
apache_pid=$!
setpriv --reuid=www-data --regid=www-data --init-groups \
    php artisan queue:work database --sleep=1 --tries=3 --no-interaction &
worker_pid=$!

wait -n "$apache_pid" "$worker_pid"
exit 1
