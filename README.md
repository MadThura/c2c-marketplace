# Second Market

Second Market is a Myanmar nationwide C2C second-hand marketplace. This repository currently contains the application foundation only: Laravel, Inertia, React, authentication scaffolding, and local infrastructure. Marketplace features such as listings, chat, reviews, and payments are not implemented yet.

## Technology stack

**Backend**

- PHP 8.5+
- Laravel 13
- MySQL 8.4
- Redis
- Laravel Fortify for Inertia session authentication
- Laravel Sanctum, prepared for a future first-party API
- Laravel Reverb
- Laravel Queue

**Frontend**

- React 19
- TypeScript
- Inertia.js
- Tailwind CSS
- shadcn/ui
- Vite
- Lucide React

## Requirements

- PHP 8.5 or newer, with `bcmath`, `ctype`, `curl`, `dom`, `fileinfo`, `gd`, `intl`, `mbstring`, `openssl`, `pdo_mysql`, `redis`, `tokenizer`, `xml`, and `zip`
- Composer 2
- Node.js 20 or newer
- npm
- MySQL 8.4
- Redis

## Installation

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Create the MySQL database:

```sql
CREATE DATABASE second_market CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Update `.env` with your local database credentials, then:

```bash
php artisan migrate
php artisan storage:link
npm install
npm run build
```

Do not commit `.env`. Local secrets belong only in that file.

## Environment setup

Copy `.env.example` and configure:

- Application name, URL, and `APP_TIMEZONE=Asia/Yangon`
- MySQL database `second_market` with `utf8mb4` / `utf8mb4_unicode_ci`
- Redis for cache, queue, and session
- Reverb application credentials
- Filesystem disks for local development

Generate Reverb credentials if they are empty:

```bash
php artisan reverb:install
```

If Redis is unavailable, you can temporarily fall back to:

```env
CACHE_STORE=database
QUEUE_CONNECTION=database
SESSION_DRIVER=database
```

## Development commands

```bash
composer run dev
```

This starts the Laravel HTTP server, queue worker, log watcher, and Vite. In separate terminals you can also run:

```bash
php artisan serve --host=127.0.0.1 --port=8000
php artisan queue:work
php artisan reverb:start
npm run dev
```

Useful checks:

```bash
php artisan test
vendor/bin/pint --test
npm run lint
npm run format:check
npm run types:check
npm run build
```

Health endpoints:

- `/up` confirms Laravel boots and the database answers `select 1`
- `/health` reports application, database, and Redis status

## Authentication notes

The Inertia app uses Fortify with session cookies, CSRF protection, email registration, login, password reset, email verification, and login throttling.

Sanctum is installed for a future API. It is not used for the current Inertia login flow.

Phone-based registration and login are planned for a later stage. They will use phone number plus password, without OTP. That work needs a unique `users.phone` column, Fortify `authenticateUsing`, and Myanmar phone-number normalization. No extra OTP package is required.

Two-factor authentication, passkeys, and social login are out of scope for the MVP.

## Documentation

- [Architecture](docs/ARCHITECTURE.md)
- [Development](docs/DEVELOPMENT.md)
