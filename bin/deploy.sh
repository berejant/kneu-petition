#!/usr/bin/env bash
# Деплой із git: CI/CD worker запускає його на сервері, у каталозі застосунку, від користувача застосунку
# (користувач php-fpm, власник storage/ і bootstrap/cache/):
#
#   bin/deploy.sh
#
# 1. git pull --ff-only поточної гілки. Якщо в каталозі є локальні зміни або pull не вдався, деплой зупиняється,
#    а код лишається попереднім.
# 2. Решту виконує щойно отримана версія цього скрипта: старі кеші, composer install, міграції, збірка фронтенду,
#    нові кеші.
#
# Помилка кроку не зупиняє наступні (новий код працює вже після pull), крім міграцій: без composer install їх
# пропущено. Якщо збірка фронтенду впала, лишається попередній public/build. Код виходу 1, якщо впав хоч один крок.
# Два деплої одночасно не працюють: другий чекає на перший (flock).
#
# Перше встановлення (.env, APP_KEY, вебсервер) роблять вручну, див. readme.md.
#
# Усе у функціях, а main викликає останній рядок: bash читає скрипт під час виконання, а git pull може його змінити.

set -uo pipefail

failed=()

# step <назва> <команда...>: виконує команду, запам'ятовує помилку; повертає 1, якщо команда впала
step() {
    local name=$1
    shift
    echo "==> $name"
    if ! "$@"; then
        echo "!! $name: помилка" >&2
        failed+=("$name")
        return 1
    fi
}

lock() {
    if ! command -v flock >/dev/null; then
        echo 'flock не знайдено: захисту від одночасного деплою немає'
        return 0
    fi
    # fd 9 лишається відкритим, а блокування чинним, і після exec
    exec 9>.git/deploy.lock
    flock -w 900 9 || { echo '!! інший деплой триває понад 15 хвилин' >&2; return 1; }
}

# shellcheck disable=SC2329 # викликає step()
build_frontend() {
    npm ci --no-audit --no-fund && npm run build
}

build() {
    step 'старі кеші' php artisan optimize:clear
    if step 'composer install' composer install --no-dev --optimize-autoloader --no-interaction --no-progress; then
        step 'міграції' php artisan migrate --force --no-interaction
    else
        echo '!! міграції пропущено: їм потрібен vendor/ нового коду' >&2
        failed+=('міграції')
    fi
    step 'фронтенд' build_frontend
    step 'нові кеші' php artisan optimize
}

main() {
    cd "$(dirname "$0")/.." || exit 1

    if [ "${1:-}" != '--after-pull' ]; then
        if [ ! -f .env ]; then
            echo '!! немає .env: перше встановлення роблять вручну (readme.md)' >&2
            exit 1
        fi
        if [ ! -O storage ] || [ ! -O bootstrap/cache ]; then
            echo "!! storage/ або bootstrap/cache/ не належить $(id -un): запустіть деплой від користувача застосунку" >&2
            exit 1
        fi
        lock || exit 1
        if [ -n "$(git status --porcelain --untracked-files=no)" ]; then
            echo '!! у каталозі є локальні зміни, деплой зупинено:' >&2
            git status --short --untracked-files=no >&2
            exit 1
        fi
        echo '==> git pull'
        if ! git pull --ff-only; then
            echo '!! git pull не вдався, більше нічого не зроблено' >&2
            exit 1
        fi
        exec bash bin/deploy.sh --after-pull
    fi

    build
    if [ "${#failed[@]}" -gt 0 ]; then
        echo "!! деплой завершено з помилками: ${failed[*]}" >&2
        exit 1
    fi
    echo 'Деплой завершено'
}

main "$@"; exit
