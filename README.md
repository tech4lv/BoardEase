# BoardEase: Boarding House Management System (REST API)
A Laravel 13 REST API built step by step following the **API Master Class in Laravel** course,
adapted to a boarding house: rooms, bookings, rent payments, tenants and users.
Both roles have CRUD:
| Resource | Admin | Client (tenant) |
|---|---|---|
| Rooms `/rooms` | Create, read, replace (PUT), update (PATCH), delete | Read (browse rooms) |
| Bookings `/bookings`, `/users/{user}/bookings` | Full CRUD on every booking, approve /
reject | Create (pending), read, update (notes, room, cancel), delete **own** bookings |
| Payments `/payments` | Full CRUD, verify / reject | Create, read **own**; update / delete
own while `pending` |
| Users `/users` | Full CRUD on admin and client accounts | - |
| Tenants `/tenants` | Read all | Read own profile |
| Auth `/auth/*` | Login, me, refresh, logout | Register, login, me, refresh, logout |
## Tech
Laravel 13, PHP 8.3+, SQLite (or MySQL), JWT (`php-open-source-saver/jwt-auth`), Scribe docs,
PHPUnit.
## Setup
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan jwt:secret
touch database/database.sqlite # or set DB_* for MySQL in .env
php artisan migrate:fresh --seed
php artisan serve
```
Seeded accounts (password: `password`):
- Admin: `admin@boardease.com`
- Client: `client@boardease.com`
## Using the API
1. `POST /api/v1/auth/login` with `{"email": "...", "password": "password"}`
2. Copy `data.access_token`, send it as `Authorization: Bearer <token>` with `Accept:
application/json`.
Bodies follow the JSON:API style used in the course:
```json
{
 "data": {
 "attributes": { "moveInDate": "2026-12-01", "notes": "Moving in next month" },
 "relationships": {
 "tenant": { "data": { "id": 12 } },
 "room": { "data": { "id": 3 } }
 }
 }
}
```
List endpoints support filters, sorting, includes and pagination, for example
`/api/v1/bookings?status=pending,approved&sort=-moveInDate&include=tenant,room&page=2`.
## Documentation and tests
- `php artisan scribe:generate` then open `/docs`, `/docs.postman`, `/docs.openapi`
- `php artisan test` runs the admin and client end-to-end feature tests
(`tests/Feature/BoardEaseApiTest.php`)