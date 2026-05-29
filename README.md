# Bri-Books Backend Assignment

Mini backend system built with Laravel + MySQL that includes JWT authentication and a Books CRUD API with search, pagination, validation, and soft delete.

## Tech Stack

- PHP 8.2+
- Laravel 12
- MySQL 8+
- `firebase/php-jwt` for JWT token generation/verification

## Setup Instructions

1. Clone this project and install dependencies:
   ```bash
   composer install
   ```
2. Copy env and generate app key:
   ```bash
   copy .env.example .env
   php artisan key:generate
   ```
3. Configure MySQL credentials in `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=bri_books
   DB_USERNAME=root
   DB_PASSWORD=
   ```
4. Set JWT configuration in `.env`:
   ```env
   JWT_SECRET=your_custom_secret_key
   JWT_TTL=3600
   ```
5. Run migrations:
   ```bash
   php artisan migrate
   ```
6. Start server:
   ```bash
   php artisan serve
   ```

Base URL:
- `http://127.0.0.1:8000`

## API Documentation

All endpoints return JSON.

### Authentication

- `POST /api/auth/register`
  - Body:
    ```json
    {
      "name": "Demo User",
      "email": "demo@example.com",
      "password": "password123"
    }
    ```

- `POST /api/auth/login`
  - Body:
    ```json
    {
      "email": "demo@example.com",
      "password": "password123"
    }
    ```
  - Response includes `token`.

- `GET /api/auth/profile` (Protected)
  - Header: `Authorization: Bearer <token>`

### Books CRUD (Protected with JWT)

- `POST /api/books` - Create book
- `GET /api/books` - List books
  - Query params:
    - `search` (optional, searches by title/author)
    - `per_page` (optional, default `10`, max `100`)
- `GET /api/books/{id}` - Get one active book
- `PUT /api/books/{id}` - Update book
- `DELETE /api/books/{id}` - Soft delete (`_deleted = 1`)

Book payload:
```json
{
  "title": "Atomic Habits",
  "author": "James Clear",
  "cover_image": "https://example.com/atomic-habits.jpg",
  "price": 499.99,
  "published_date": "2018-10-16"
}
```

## Database Files

- Laravel migrations: `database/migrations`

## Swagger Documentation

Interactive API docs are available via **L5-Swagger**.

1. Set your API base URL in `.env` (must match where `php artisan serve` runs):
   ```env
   L5_SWAGGER_CONST_HOST=http://127.0.0.1:8000/api
   ```
2. Generate / refresh the OpenAPI spec:
   ```bash
   php artisan l5-swagger:generate
   ```
3. Open Swagger UI in the browser:
   - `http://127.0.0.1:8000/api/documentation`

**Using protected endpoints in Swagger UI**

1. Call `POST /auth/login` and copy the `token` from the response.
2. Click **Authorize** in Swagger UI.
3. Enter: `Bearer <your_token>` (or just paste the token if the UI adds `Bearer` automatically).
4. Try Books endpoints.

OpenAPI source annotations live in `app/OpenApi/`. Generated JSON: `storage/api-docs/api-docs.json`.

## Postman Collection

- Collection file: `postman/Bri-Books.postman_collection.json`
- Import into Postman, then set:
  - `base_url` (default `http://127.0.0.1:8000`)
  - `token` from login response

## Security Notes

- Passwords are hashed using Laravel hashing (`Hash::make`, which uses `password_hash()` under the hood).
- JWT signature validation + expiration checks in custom middleware.
- Input validation is applied on auth and books endpoints.
- Eloquent ORM is used (no raw SQL queries).
