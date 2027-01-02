# KNEU Online petitions

## Вимоги

- PHP 8.4.1+ (цього вимагає `composer.lock`; CI перевіряє 8.4 і 8.6)
- Composer 2
- Node.js 20.19+ / 22.12+ (для збірки фронтенду через Vite)

## Встановлення

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate

npm ci
npm run build
```

Для розробки фронтенду: `npm run dev` (Vite з hot reload).

## Деплой

```bash
bin/deploy.sh
```

Скрипт запускає CI/CD worker на сервері, у каталозі застосунку, від користувача php-fpm. Він робить `git pull`,
`composer install --no-dev`, міграції, збірку фронтенду (`public/build` не зберігається в репозиторії) і кеші Laravel.
Код виходу 1 означає, що якийсь крок не вдався. Перше встановлення (`.env`, ключ, вебсервер) роблять вручну.

## Тести

```bash
composer test
```

GitHub Actions (`.github/workflows/ci.yml`) запускає тести і збірку фронтенду для кожного PR і для `master`.
