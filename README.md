# HRIS Backend (Laravel API)

REST API for the Employee Registration System. Handles employees, master data (departments, designations, employment types), validation, and profile photo storage.

---

## Technology stack

| Technology | Version |
|------------|---------|
| PHP | **^8.3** (tested on 8.3 – 8.5) |
| Laravel | **^13.8** (e.g. 13.9.x) |
| MySQL | **8.0+** |
| Composer | **2.6+** |

### Main Composer packages

| Package | Version |
|---------|---------|
| `laravel/framework` | ^13.8 |
| `laravel/tinker` | ^3.0 |

Dev dependencies include PHPUnit ^12.5, Laravel Pint ^1.27, Faker ^1.23.

---

## Prerequisites

Before you start, install and verify:

```bash
php -v          # Must be 8.3 or higher
composer -V     # Composer 2.x
mysql --version # MySQL 8.0+
```

### PHP extensions

Enable these extensions (names may vary by OS):

- `openssl`, `pdo`, `pdo_mysql`, `mbstring`, `tokenizer`, `xml`, `ctype`, `json`, `fileinfo`, `curl`

On macOS with Homebrew PHP, extensions are often included by default.

---

## Step-by-step setup

### 1. Go to the backend folder

```bash
cd hris-backend
```

(From the project root: `cd hris-system/hris-backend`.)

### 2. Install PHP dependencies

```bash
composer install
```

If Composer is slow, wait until it finishes. You should see a `vendor/` folder.

### 3. Create the MySQL database (required once)

**Migrations create tables inside a database — they do not create the MySQL database itself.**  
If the database does not exist yet, `php artisan migrate` will fail with a connection or “unknown database” error.

Create `hris_db` in any of these ways:

- **MySQL Workbench:** connect to your server → **Schemas** → right‑click → **Create Schema…** → name it `hris_db` → Apply  
- **Command line:**

```sql
CREATE DATABASE hris_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

If Workbench (or another tool) already created the schema when you set things up, you can skip this step — just make sure `DB_DATABASE` in `.env` matches the schema name exactly.

> **SQLite only:** If you switch `.env` to `DB_CONNECTION=sqlite`, you do not run `CREATE DATABASE`. Create the file instead: `touch database/database.sqlite`, then run migrations — Laravel will create the tables in that file.

### 4. Environment file

Copy the example environment file:

```bash
cp .env.example .env
```

Edit `.env` and set at least these values:

```env
APP_NAME=HRIS
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=hris_db
DB_USERNAME=root
DB_PASSWORD=your_mysql_password
```

Replace `your_mysql_password` with your real MySQL password. On some local setups the password is empty:

```env
DB_PASSWORD=
```

Generate the application key:

```bash
php artisan key:generate
```

### 5. Run database migrations

Creates all **tables** in your existing database (`employees`, `departments`, `designations`, `employment_types`, etc.):

```bash
php artisan migrate
```

If you see connection errors, double-check `DB_*` settings and that MySQL is running.

### 6. Seed master data

Loads departments, designations, and employment types required for the registration form:

```bash
php artisan db:seed
```

### 7. Link public storage (profile photos)

Profile images are stored under `storage/app/public` and served from `/storage/...`:

```bash
php artisan storage:link
```

### 8. Start the API server

```bash
php artisan serve
```

The API runs at **http://localhost:8000**.

Test in a browser or terminal:

```bash
curl http://localhost:8000/api/departments
```

You should get JSON with `"success": true` and a list of departments.

---

## API endpoints

Base URL: `http://localhost:8000/api`

| Method | Endpoint | Description |
|--------|----------|-------------|
| `GET` | `/employees` | List employees (supports `search`, filters, `page`) |
| `POST` | `/employees` | Create employee |
| `GET` | `/employees/{id}` | Get one employee |
| `PUT` | `/employees/{id}` | Update employee |
| `DELETE` | `/employees/{id}` | Delete employee (soft delete) |
| `GET` | `/departments` | List departments |
| `GET` | `/designations` | List designations |
| `GET` | `/employment-types` | List employment types |

### Example: list employees

```bash
curl "http://localhost:8000/api/employees?page=1"
```

### Example: create employee (minimal)

Use the frontend form for file uploads, or send JSON:

```bash
curl -X POST http://localhost:8000/api/employees \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "first_name": "Jane",
    "last_name": "Doe",
    "email": "jane.doe@example.com",
    "phone_number": "0771234567",
    "gender": "female",
    "date_of_birth": "1995-06-15",
    "department_id": 2,
    "designation_id": 1,
    "employment_type_id": 1,
    "joining_date": "2024-01-10",
    "status": "active",
    "address": "123 Main Street, Colombo",
    "emergency_contact_name": "John Doe",
    "emergency_contact_number": "0779876543"
  }'
```

---

## Project layout (backend)

```
app/
├── Http/Controllers/Api/    # API controllers
├── Models/                  # Eloquent models
├── Repositories/            # Data access layer
├── Services/                # e.g. ProfilePhotoService
database/
├── migrations/              # Schema versions
└── seeders/                 # Master data
routes/
└── api.php                  # API routes
public/
└── storage -> ../storage/app/public   # After storage:link
```

---

## Useful commands

| Command | Purpose |
|---------|---------|
| `php artisan serve` | Start dev server (port 8000) |
| `php artisan migrate` | Run pending migrations |
| `php artisan migrate:fresh --seed` | Reset DB and re-seed (⚠ deletes data) |
| `php artisan db:seed` | Run seeders only |
| `php artisan storage:link` | Expose uploaded files |
| `php artisan route:list --path=api` | List API routes |
| `composer test` or `php artisan test` | Run tests |

---

## Configuration notes

### `APP_URL`

Must match how you access the backend (used for storage URLs):

```env
APP_URL=http://localhost:8000
```

### SQLite (optional)

The default `.env.example` includes SQLite for quick Laravel demos. **This HRIS project is intended to use MySQL.** For SQLite, change `DB_CONNECTION=sqlite` and comment out MySQL variables, then run `touch database/database.sqlite` before migrating.

---

## Troubleshooting

| Error | Solution |
|-------|----------|
| `SQLSTATE[HY000] [1045] Access denied` | Wrong `DB_USERNAME` / `DB_PASSWORD` in `.env` |
| `Unknown database 'hris_db'` | Create the database (step 3) |
| `Base table or view not found` | Run `php artisan migrate` |
| Empty dropdowns in UI | Run `php artisan db:seed` |
| 500 on create with photo | Run `php artisan storage:link`; check `storage/` is writable |
| `The email has already been taken` | Expected — emails must be unique |
| Port 8000 in use | `php artisan serve --port=8001` and update frontend `VITE_API_BASE_URL` |

---

## API documentation

Endpoint reference and Postman collection: **[docs/API.md](docs/API.md)**

Import **`docs/HRIS-API.postman_collection.json`** in Postman (with optional **`docs/HRIS-API.postman_environment.json`**).

## Next step

Start the frontend — see **[../hris-frontend/README.md](../hris-frontend/README.md)** and the root **[../README.md](../README.md)**.
