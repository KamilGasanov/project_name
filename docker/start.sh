#!/usr/bin/env bash
set -euo pipefail

web_user=(setpriv --reuid=www-data --regid=www-data --init-groups)

"${web_user[@]}" php artisan db:seed --class=RoleSeeder --force

pids=()
stop_processes() {
    for pid in "${pids[@]}"; do
        kill -TERM "$pid" 2>/dev/null || true
    done
    wait || true
}
trap stop_processes EXIT
trap 'exit 130' INT
trap 'exit 143' TERM

apache2-foreground &
pids+=("$!")
"${web_user[@]}" php artisan queue:work database --sleep=1 --tries=3 --no-interaction &
pids+=("$!")

if [[ "${LAB_SCHEDULER_ENABLED:-0}" == 1 ]]; then
    "${web_user[@]}" php artisan schedule:work --no-interaction &
    pids+=("$!")
fi

wait -n "${pids[@]}"
exit 1
