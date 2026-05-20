# HRIS API Documentation

REST API for the Employee Registration module.

**Base URL (local):** `http://localhost:8000/api`

All responses use JSON. Send `Accept: application/json` on every request.

---

## Quick start (Postman / Bruno / curl)

1. Start the backend: `cd hris-backend && php artisan serve`
2. Import the collection:
   - **Postman:** File → Import → `docs/HRIS-API.postman_collection.json`
   - **Bruno:** Import collection (Open Collection) or copy requests from this doc
3. Optional: import environment `docs/HRIS-API.postman_environment.json` and select **HRIS Local**

---

## Response format

### Success

```json
{
  "success": true,
  "message": "Optional message",
  "data": {}
}
```

### Validation error (422)

```json
{
  "message": "The email has already been taken.",
  "errors": {
    "email": ["This email address is already assigned to another employee."]
  }
}
```

### Not found (404)

```json
{
  "success": false,
  "message": "Record not found."
}
```

### Server error (500)

```json
{
  "success": false,
  "message": "An unexpected error occurred. Please try again later."
}
```

---

## Master data

Loaded from the database via API (no admin screens). Seed with `php artisan db:seed`.

### List departments

`GET /departments`

**Response `data`:** array of `{ id, department }` (frontend maps `department` → `name`).

### List designations

`GET /designations`

**Response `data`:** array of `{ id, designation, department_id }`.

### List employment types

`GET /employment-types`

**Response `data`:** array of `{ id, employment_type }`.

---

## Employees

### List employees (paginated, search & filter)

`GET /employees`

| Query param | Type | Description |
|-------------|------|-------------|
| `search` | string | Matches first name, last name, or email |
| `department_id` | integer | Filter by department |
| `designation_id` | integer | Filter by designation |
| `employment_type_id` | integer | Filter by employment type |
| `status` | string | `active`, `inactive`, `probation`, `resigned` |
| `page` | integer | Page number (10 per page) |

**Example:** `GET /employees?search=john&department_id=2&page=1`

**Response `data`:** Laravel pagination object (`current_page`, `data`, `total`, `last_page`, etc.). Each employee includes `department`, `designation`, `employment_type` when loaded.

### Get one employee

`GET /employees/{id}`

**Response `data`:** single employee with relations.

### Create employee

`POST /employees`

**Headers:** `Content-Type: application/json`

**Body (JSON):**

| Field | Required | Rules |
|-------|----------|--------|
| `first_name` | Yes | string, max 255 |
| `last_name` | Yes | string, max 255 |
| `email` | Yes | valid email, unique |
| `phone_number` | Yes | string, max 20 |
| `gender` | Yes | `male`, `female`, `other` |
| `date_of_birth` | Yes | date, 18–100 years old, not future |
| `department_id` | Yes | exists in `departments` |
| `designation_id` | Yes | exists in `designations` |
| `employment_type_id` | Yes | exists in `employment_types` |
| `joining_date` | Yes | date, year ≥ 2000, not future, ≥ DOB |
| `status` | Yes | `active`, `inactive`, `probation`, `resigned` |
| `profile_photo` | No | base64 data URL string or `null` |
| `address` | Yes | string, min 5 characters |
| `emergency_contact_name` | Yes | string, max 255 |
| `emergency_contact_number` | Yes | string, max 20 |

**Example body:**

```json
{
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
  "profile_photo": null,
  "address": "123 Main Street, Colombo",
  "emergency_contact_name": "John Doe",
  "emergency_contact_number": "0779876543"
}
```

**Success:** `201` with `message` and `data` (created employee).

**Employee ID (`employee_number`):** Auto-generated on insert by the API (e.g. `EMP-00014`). Sequential `EMP-#####` values are stored in the database and returned in responses; clients must not send this field on create or update.

### Update employee

`PUT /employees/{id}`

Same body rules as create, except `email` must be unique excluding the current employee.

**Success:** `200` with updated `data`.

### Soft delete employee

`DELETE /employees/{id}`

Sets `deleted_at` (record hidden from normal queries, not permanently removed).

**Success:** `200` with `message`: `"Employee deleted successfully"`.

---

## Profile photos

- Upload from the **frontend** as a base64 data URL in `profile_photo` on create/update.
- Stored under `storage/app/public/profile-photos/`.
- Served at `{APP_URL}/storage/profile-photos/...` (run `php artisan storage:link`).
- API returns a full or relative URL depending on `APP_URL`.

---

## Example curl commands

```bash
# Departments
curl -s http://localhost:8000/api/departments | jq

# List employees
curl -s "http://localhost:8000/api/employees?page=1" | jq

# Create employee
curl -s -X POST http://localhost:8000/api/employees \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d @docs/examples/create-employee.json

# Get employee
curl -s http://localhost:8000/api/employees/1 | jq

# Delete employee (soft)
curl -s -X DELETE http://localhost:8000/api/employees/1 | jq
```

---

## Postman collection files

| File | Purpose |
|------|---------|
| `docs/HRIS-API.postman_collection.json` | All endpoints, sample bodies |
| `docs/HRIS-API.postman_environment.json` | Variable `baseUrl` = `http://localhost:8000/api` |

### Import in Postman

1. Open Postman → **Import**
2. Drop `HRIS-API.postman_collection.json` (and optionally the environment file)
3. Select environment **HRIS Local** in the top-right dropdown
4. Run **Employees → List Employees** to verify

### Import in Bruno

1. Create or open a collection folder
2. Use **Import Collection** and choose the Postman JSON, or recreate requests from this document
3. Set collection variable `baseUrl` to `http://localhost:8000/api`

---

## Health check

`GET http://localhost:8000/up` — Laravel health endpoint (not under `/api`).
