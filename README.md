# School Voting App

Laravel 13 · MySQL · Blade · Tailwind CSS v4 · Alpine.js

## Setup

```bash
composer install
npm install && npm run build
cp .env.example .env          # set DB_DATABASE / DB_USERNAME / DB_PASSWORD for MySQL
php artisan key:generate
php artisan storage:link
php artisan migrate:fresh --seed
php artisan serve             # http://localhost:8000
```

## Sample logins

| Role  | Where                | Credentials                                  |
|-------|----------------------|----------------------------------------------|
| Admin | `/admin/login`       | `admin@school.edu` / `password`              |
| Voter | `/login/voter`       | `VOTE-8X92K`, `VOTE-A7M3Q`, `VOTE-K4P9T`, `VOTE-R2W6H`, `VOTE-Z5N8D` |

`VOTE-R2W6H` and `VOTE-Z5N8D` have not voted in anything yet; all five can vote in the active 2026 election.
Printable ID slips for every voter: `/admin/voters/print`.

## Notes

- Admins use the `web` guard (`users.is_admin`); voters use a separate session guard `voter` (`voters` table, passwordless).
- `votes` has a unique index on `(election_id, position_id, voter_id)`; ballots are written inside `DB::transaction` with a row lock on the election.
- Candidates, positions and voters that already have votes cannot be deleted, to protect results.
- Tests: `php artisan test`
