# Architecture

Second Market is a modular monolith. Laravel owns HTTP, authentication, queues, broadcasting, and persistence. React pages are rendered through Inertia.js. The marketplace database schema is in place; marketplace screens are not built yet.

## Modular monolith

The application stays in one deployable Laravel codebase. Domain work lives in `Modules/` so later marketplace features can grow without splitting into networked services.

```
Modules/
  Listings/
    Actions/
    DTOs/
    Enums/
    Events/
    Exceptions/
    Http/
      Controllers/
      Requests/
      Resources/
    Jobs/
    Models/
    Policies/
    Queries/
    Services/
    Providers/
  Categories/
  Identity/
  Users/
  Sellers/
  Locations/
  Conversations/
  Notifications/
  Reviews/
  Reports/
  Admin/
```

Every module uses that same folder layout. Existing models, enums, controllers, requests, and policies already sit in those folders. Empty folders are kept with `.gitkeep` until a module needs a class there.

Each module registers a service provider from `bootstrap/providers.php`. A module loads its own routes from `Http/routes.php` when that file exists. Composer autoloads `Modules\` from `Modules/`.

Shared HTTP controllers, middleware, form requests, and resources stay in `app/Http`. Cross-cutting helpers belong in `app/Support`.

Fortify authentication currently remains in Laravel's default locations. Identity can absorb that wiring later without changing the session-based Inertia flow.

## Frontend organization

```
resources/js/
  components/
  layouts/
  pages/
  hooks/
  lib/
  types/
  features/
```

- `components/` holds reusable UI, including shadcn/ui primitives in `components/ui`
- `layouts/` contains guest, authentication, application, and settings layouts
- `pages/` contains Inertia page components
- `features/` is reserved for later marketplace UI modules
- `types/` holds shared TypeScript types

The starter kit layouts remain in place:

- Guest layout wraps the public welcome page
- Auth layout wraps login, registration, and password reset
- Application layout wraps authenticated pages such as the dashboard
- Settings layout nests inside the application layout

## Request lifecycle

1. A browser request hits Laravel through `public/index.php`.
2. Global and `web` middleware run, including session, CSRF, appearance, and Inertia shared props.
3. The matching route invokes a controller or Fortify action.
4. Laravel returns either JSON, a redirect, or an Inertia response.
5. Inertia loads the matching React page and layout.

Authenticated Inertia routes use the `web` guard and session cookie. Login attempts are throttled by Fortify.

## Inertia.js integration

Inertia connects Laravel routes to React pages without a separate SPA API. `HandleInertiaRequests` shares the application name, authenticated user, and sidebar state. Wayfinder generates typed route helpers for the frontend.

Laravel Echo is configured for Reverb in `resources/js/app.tsx`. No marketplace channels or chat events are registered yet.

## Authentication architecture

- Fortify handles email registration, login, password reset, email verification, password confirmation, and login throttling.
- Sanctum is installed so a later first-party API can issue tokens without changing the Inertia session flow.
- Phone login is documented for a later stage and is not implemented.

## Real-time and storage

Reverb is configured for broadcasting, with Redis available for queueing and optional horizontal scaling. Local disks are prepared for avatars, identity documents, and listing images, and those disks can later point at S3-compatible object storage.
