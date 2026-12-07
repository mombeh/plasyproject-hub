# Backend Endpoints & Configuration

All admin endpoints require `auth`, `verified`, and `App\Http\Middleware\EnsureUserIsAdmin` (`is_admin === true`). Unauthenticated requests redirect to `/login` (`302`) or return `401` for JSON; authenticated non-admin requests receive `403`. Public registration (`/register`) is disabled in `config/fortify.php`.

---

## 1. Public Contact Form

### `POST /contact` (`contact.store`)
- **Middleware:** `web`, `throttle:5,1` (`5` requests per minute).
- **Request Body (`StoreContactRequest`):**
  - `name` — required, string, max `120` (CR/LF stripped)
  - `email` — required, valid email, max `255` (CR/LF stripped)
  - `category` — required, one of: `Job Opportunity`, `Consulting`, `Training`, `Mentorship`
  - `subject` — required, string, max `180` (CR/LF stripped)
  - `message` — required, string, min `10`, max `5000`
- **Behavior:**
  - Persists a `ContactEnquiry` row in `contact_enquiries` (default `status`: `new`).
  - Sends `App\Mail\ContactEnquiryReceived` to `config('mail.contact_recipient')` (default `plasidussirri@gmail.com`) with `Reply-To` set to the visitor's email and name, and sets `emailed_at` on success.
- **Responses:**
  - **Web / Inertia success:** Redirect back (`302`) with session flash `success`: `"Your enquiry has been submitted successfully."`
  - **JSON success (`Accept: application/json`):** `201 Created`
    ```json
    {
      "message": "Your enquiry has been submitted successfully.",
      "enquiry": { "id": 1, "name": "...", "email": "...", "category": "...", "subject": "...", "message": "...", "status": "new", "emailed_at": "..." }
    }
    ```
  - **Validation error:** `302` with field errors (Web/Inertia) or `422 Unprocessable Entity` (JSON).
  - **Rate limit exceeded:** `429 Too Many Requests`.
  - **Mail transport failure:** Logs exception internally (`report($exception)`), keeps stored enquiry (`emailed_at = null`), and returns a safe generic message without internal details (`302` with `errors.contact` for Web/Inertia, or `503 Service Unavailable` JSON).

---

## 2. Admin Dashboard & Enquiries

### `GET /dashboard` (`dashboard`)
- **Response:** Inertia `Dashboard` page with props:
  - `enquiries`: latest `50` `ContactEnquiry` records
  - `stats`: `{ "total": int, "new": int, "pending": int, "reviewed": int, "resolved": int, "read": int, "replied": int, "archived": int }`

### `GET /dashboard/enquiries` (`enquiries.index`)
- **Query Parameters:**
  - `status` (optional) — one of: `new`, `pending`, `reviewed`, `resolved`, `read`, `replied`, `archived`
- **Response (`200 OK` JSON):** Laravel paginated `ContactEnquiry` list (`20` per page, ordered newest first). Invalid `status` returns `422`.

### `GET /dashboard/enquiries/{contactEnquiry}` (`enquiries.show`)
- **Response (`200 OK` JSON):**
  ```json
  {
    "enquiry": {
      "id": 1,
      "name": "Jane Doe",
      "email": "jane@example.com",
      "category": "Consulting",
      "subject": "Workflow setup enquiry",
      "message": "...",
      "status": "new",
      "emailed_at": "2026-12-06T23:00:00.000000Z",
      "created_at": "2026-12-06T23:00:00.000000Z",
      "updated_at": "2026-12-06T23:00:00.000000Z"
    }
  }
  ```

### `PATCH /dashboard/enquiries/{contactEnquiry}` (`enquiries.update`)
- **Request Body (`UpdateContactEnquiryRequest`):**
  - `status` — required, one of: `new`, `pending`, `reviewed`, `resolved`, `read`, `replied`, `archived`
- **Response:** Redirect back (`302`) with session flash `success`: `"Enquiry status updated."` (`422` on invalid `status`).

### `DELETE /dashboard/enquiries/{contactEnquiry}` (`enquiries.destroy`)
- **Response:** Deletes the enquiry and redirects back (`302`) with session flash `success`: `"Enquiry deleted."`

---

## 3. Production Email & Admin Environment Variables

Set these in production `.env`:

```dotenv
MAIL_MAILER=smtp
MAIL_SCHEME=smtps
MAIL_HOST=your-smtp-host
MAIL_PORT=465
MAIL_USERNAME=your-smtp-username
MAIL_PASSWORD=your-smtp-password
MAIL_FROM_ADDRESS="noreply@yourdomain.com"
MAIL_FROM_NAME="${APP_NAME}"
CONTACT_RECIPIENT=plasidussirri@gmail.com

ADMIN_NAME="Sirri Placidus"
ADMIN_EMAIL=plasidussirri@gmail.com
ADMIN_PASSWORD=replace-with-strong-password
```

`php artisan db:seed` requires a non-empty `ADMIN_PASSWORD` and valid `ADMIN_EMAIL` (otherwise `DatabaseSeeder` throws a `RuntimeException`).
