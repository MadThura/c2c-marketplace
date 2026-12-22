# Development

This guide covers local setup for the Second Market foundation.

## Local development setup

1. Install PHP 8.5+, Composer, Node.js 20+, MySQL 8.4, and Redis.
2. Install PHP extensions required by Laravel, plus `pdo_mysql` and `redis`.
3. From the project root:

```bash
composer install
cp .env.example .env
php artisan key:generate
npm install
```

4. Configure `.env`, migrate, link storage, and start the app.

```bash
php artisan migrate
php artisan storage:link
composer run dev
```

The default local URL is `http://localhost:8000` unless you change `APP_URL` and the serve port.

## Database setup

Create the database with the required charset and collation:

```sql
CREATE DATABASE second_market CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'second_market'@'127.0.0.1' IDENTIFIED BY 'your-local-password';
GRANT ALL PRIVILEGES ON second_market.* TO 'second_market'@'127.0.0.1';
FLUSH PRIVILEGES;
```

Then set:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=second_market
DB_USERNAME=second_market
DB_PASSWORD=your-local-password
DB_CHARSET=utf8mb4
DB_COLLATION=utf8mb4_unicode_ci
APP_TIMEZONE=Asia/Yangon
```

Each table is created by one `create_` migration. Do not add later `add_` migrations for columns that belong on that table. After this merge, rebuild a local database that already ran the old `add_` migrations:

```bash
php artisan migrate:fresh --seed
```

Run migrations and, for local development, the demo seeders:

```bash
php artisan migrate
php artisan migrate:fresh --seed
```

`php artisan db:seed` can be re-run for locations, categories, and demo users. Listing, favorite, conversation, and moderation demo rows are intended for a fresh database.

Demo accounts use the password `password`:

- `admin@secondmarket.test`
- `seller.verified1@secondmarket.test` through `seller.verified5@secondmarket.test`
- `seller.unverified1@secondmarket.test` through `seller.unverified5@secondmarket.test`
- `buyer1@secondmarket.test` through `buyer10@secondmarket.test`

Listing images use local placeholders in `public/demo/listings`. Identity demo files use `public/demo/identity/nrc-placeholder.svg`. These are not real product photos or identity documents.

## Redis setup

Start Redis locally and confirm it responds:

```bash
redis-cli ping
```

The application uses Redis for cache, queues, and sessions:

```env
CACHE_STORE=redis
QUEUE_CONNECTION=redis
SESSION_DRIVER=redis
REDIS_CLIENT=phpredis
REDIS_HOST=127.0.0.1
REDIS_PORT=6379
```

If Redis is unavailable, switch those three drivers to `database` until Redis is running again.

Start a queue worker when testing queued jobs or broadcast events:

```bash
php artisan queue:work
```

## Reverb setup

Broadcasting is configured for Laravel Reverb. Set credentials in `.env`:

```env
BROADCAST_CONNECTION=reverb
REVERB_APP_ID=
REVERB_APP_KEY=
REVERB_APP_SECRET=
REVERB_HOST=localhost
REVERB_PORT=8080
REVERB_SCHEME=http
```

Start the websocket server:

```bash
php artisan reverb:start
```

The React app configures Echo from the `VITE_REVERB_*` variables. Horizontal scaling can later be enabled with `REVERB_SCALING_ENABLED=true` and a shared Redis instance.

## Storage setup

Development uses the local filesystem. Public files are stored under `storage/app/public` and served through the `public/storage` symlink:

```bash
php artisan storage:link
```

Named disks are ready for later work:

- `avatars`
- `identity-documents`
- `listing-images`

Each disk can switch to S3-compatible storage by changing its `FILESYSTEM_*_DRIVER` value and providing AWS credentials.

## Testing and formatting

Backend tests use Pest:

```bash
php artisan test
```

PHP formatting uses Laravel Pint:

```bash
vendor/bin/pint
vendor/bin/pint --test
```

Frontend checks:

```bash
npm run lint
npm run format:check
npm run types:check
npm run build
```

Apply frontend fixes with:

```bash
npm run lint:fix
npm run format
```

## Health checks

```bash
curl http://localhost:8000/up
curl http://localhost:8000/health
```

`/up` fails if Laravel cannot boot or the database probe fails. `/health` also checks Redis.
