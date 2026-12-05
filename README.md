# Admin boilerplate

A focused hospital administration starter containing only:

- authentication and My Profile
- notices, including the public notice API
- support tickets, including the public submission API
- users, roles, and route-based permissions
- business settings
- application error-log viewer

## Setup

```bash
cp .env.example .env
composer install
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The default seeded administrator is `admin@example.com` with password `password`.
Set `ADMIN_EMAIL`, `ADMIN_NAME`, and `ADMIN_PASSWORD` before seeding to override it.

Run the queue worker when ticket email or SMS replies are enabled:

```bash
php artisan queue:work
```

## Maintenance

```bash
php artisan sync:permissions
php artisan test
```

`sync:permissions` creates permissions from retained named admin routes and removes permissions/modules whose routes no longer exist.
