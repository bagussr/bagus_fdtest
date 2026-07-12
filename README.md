# bagus_fdtests

Laravel 13 technical test application for authentication, user listing, and book management.

## Repository And Database Naming

- Git repository name: `bagus_fdtests`
- PostgreSQL database name: `bagus_fdtests`

## Tech Stack

- PHP 8.3
- Laravel 13
- Blade (Laravel Breeze auth scaffolding)
- PostgreSQL
- Pest (unit + integration tests)

## Implemented Requirements

### Authentication

- Login with email/password
- Register with email/password
- Forgot password and reset password flow (no SMTP/email sending; direct reset flow after entering email)
- No email verification requirement (users can register and access app features immediately)
- Change password in profile
- Password hashing uses Laravel Hash facade (bcrypt by default)

### Home Page

- Displays authenticated user details (name, email)

### Home => User List

- Displays users from database
- Shows name, email, and account creation date
- Search by name or email

### Home => Book Management

- Add, view, update, and delete books
- Fields: title, author, description, cover image, rating (1-5)
- Each user manages only their own books (policy-based authorization)
- Cover image upload is stored on the public disk (`storage/app/public/book-covers`) and served via storage symlink

### Public Landing Page (Unauthenticated)

- Shows uploaded books
- Filters by author, date uploaded, and rating
- Pagination enabled

### Testing

- Unit test for book policy authorization behavior
- Integration/feature tests for book management
- Breeze authentication feature tests are included

## Installation

1. Clone repository and move into it.

```bash
git clone <your-repo-url>
cd bagussr_fdtest
```

2. Install dependencies.

```bash
composer install
npm install
```

3. Copy env file and generate app key.

```bash
cp .env.example .env
php artisan key:generate
```

4. Configure PostgreSQL in `.env`.

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=bagus_fdtests
DB_USERNAME=postgres
DB_PASSWORD=postgres
```

5. Create database in PostgreSQL.

```sql
CREATE DATABASE bagus_fdtests;
```

6. Run migrations.

```bash
php artisan migrate
```

7. Create storage symlink for uploaded book covers (required so cover images can be loaded in browser).

```bash
php artisan storage:link
```

Optional verification:

```bash
ls -ld public/storage
```

8. Start development servers.

```bash
php artisan serve
npm run dev
```

## Run Tests

```bash
php artisan test
```

## Notes

- Book cover uploads are stored in `storage/app/public/book-covers`.
- If covers are not visible in browser, run `php artisan storage:link` and refresh the page.
- Authorization is enforced with `BookPolicy` to prevent cross-user modifications.
- Auth routes and features are scaffolded using Laravel Breeze (Blade).
