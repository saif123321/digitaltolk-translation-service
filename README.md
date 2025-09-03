# Translation Management Service

## Setup
- `cp .env.example .env` and set DB vars.
- `composer install && php artisan key:generate`
- `php artisan migrate --seed`
- Issue a token: `php artisan tinker` -> `User::factory()->create()->createToken('dev')->plainTextToken`
- Start: `php artisan serve`

## Endpoints (Bearer token required)
- `GET /api/translations` — search (key, content, tag, locale, per_page)
- `POST /api/translations` — upsert
- `GET /api/translations/{id}` — show
- `PUT /api/translations/{id}` — update
- `GET /api/translations/export` — grouped export {locale: {key: content}} with ETag

- Indexed queries (tag, locale, key) 
- Export uses chunking + short-TTL cache; cache is busted on writes
