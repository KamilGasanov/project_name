#!/usr/bin/env bash
set -euo pipefail

cd -- "$(dirname -- "${BASH_SOURCE[0]}")"

port=${LAB_PORT:-3000}
export DB_CONNECTION=sqlite
export DB_DATABASE=${LAB_DB_PATH:-"$PWD/database/6_articles.sqlite"}
export QUEUE_CONNECTION=database

if ! php -r '$socket = @stream_socket_server("tcp://0.0.0.0:".$argv[1]); exit($socket === false ? 1 : 0);' "$port"; then
    printf 'Не удалось занять порт %s. Остановите старый сервер или задайте LAB_PORT.\n' "$port" >&2
    exit 1
fi

if [[ -s "$DB_DATABASE" ]]; then
    php artisan migrate --force
    php artisan db:seed --class=RoleSeeder --force
else
    touch -- "$DB_DATABASE"
    php artisan migrate --force --seed
fi

server_pid=
worker_pid=
stop_processes() {
    for pid in "$server_pid" "$worker_pid"; do
        if [[ -n "$pid" ]]; then
            kill -TERM "$pid" 2>/dev/null || true
        fi
    done
    wait || true
}
trap stop_processes EXIT
trap 'exit 130' INT
trap 'exit 143' TERM

php artisan serve --host=0.0.0.0 --port="$port" --tries=1 &
server_pid=$!
php artisan queue:work database --no-interaction &
worker_pid=$!

printf 'Лабораторные: http://localhost:%s/14_mass_1\n' "$port"
printf 'Сайт и очередь останавливаются через Ctrl+C.\n'
wait -n "$server_pid" "$worker_pid"
