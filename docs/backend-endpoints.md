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
    - Then sends `App\Mail\ContactEnquiryReceived` (via `App\Actions\SendContactEnquiryEmail`) to `config('mail.contact_recipient')` (default `plasidussirri@gmail.com`) with `Reply-To` set to the visitor's email and name, and sets `emailed_at` on success.
- **Responses:**
    - **Web / Inertia success:** Redirect back (`302`) with session flash `success`: `"Your enquiry has been submitted successfully."`
    - **JSON success (`Accept: application/json`):** `201 Created`
        ```json
        {
            "message": "Your enquiry has been submitted successfully.",
            "enquiry": {
                "id": 1,
                "name": "...",
                "email": "...",
                "category": "...",
                "subject": "...",
                "message": "...",
                "status": "new",
                "created_at": "..."
            }
        }
        ```
    - **Validation error:** `302` with field errors (Web/Inertia) or `422 Unprocessable Entity` (JSON).
    - **Rate limit exceeded:** `429 Too Many Requests`.
    - **Mail transport failure:** The enquiry is already stored, so the visitor gets the **same success response** (asking them to retry would only create duplicates). The exception is logged (`report()`), never shown to the visitor, and the enquiry keeps `emailed_at = null`: the dashboard shows it as "Not confirmed as sent". Once mail works, send the backlog with `php artisan enquiries:send-pending`. SMTP connections time out after `MAIL_TIMEOUT` seconds (default `10`) so a hanging mail server cannot exceed PHP's execution limit.

### `php artisan enquiries:send-pending` (console)

- Emails every enquiry with `emailed_at = null`, oldest first, and sets `emailed_at` for each one sent.
- Prints `Sent X of Y pending enquiries.` and exits non-zero if any could not be sent (they stay pending). Prints `No pending enquiries.` when there is nothing to do.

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
MAIL_TIMEOUT=10
CONTACT_RECIPIENT=plasidussirri@gmail.com

ADMIN_NAME="Sirri Placidus"
ADMIN_EMAIL=plasidussirri@gmail.com
ADMIN_PASSWORD=replace-with-strong-password
```

`php artisan db:seed` requires a non-empty `ADMIN_PASSWORD` and valid `ADMIN_EMAIL` (otherwise `DatabaseSeeder` throws a `RuntimeException`).

Production also needs the database settings (`DB_CONNECTION=pgsql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, or a single `DB_URL`), `APP_KEY` and `APP_URL` (passkeys only work on the domain in `APP_URL`).

---

## 4. Deploying the Docker image

1. Set the environment variables from section 3 on the host.
2. Start the container. With `AUTORUN_ENABLED=true` (set in the `Dockerfile`) it runs `storage:link`, waits up to 30 seconds for the database, runs `migrate --force`, then `optimize`. If any step fails, the container stops before Nginx starts.
3. Create the administrator once: `php artisan db:seed --force` inside the container. Re-running it is safe: it does not duplicate the admin or change an existing password.
4. Submit the contact form and confirm the email reaches `CONTACT_RECIPIENT`, with the visitor's address as Reply-To.
5. If any enquiry shows "Not confirmed as sent" on the dashboard, fix the mail settings and run `php artisan enquiries:send-pending`.

The local `database/*.sqlite` files are excluded from the image (`.dockerignore`), so production always uses the database configured in its environment.
