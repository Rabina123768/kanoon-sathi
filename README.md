# Kanoon Sathi — Legal Assistant Website for Nepal

A PHP + MySQL web platform connecting Nepali citizens with verified lawyers,
and providing a searchable guide to the documents required for common civil
procedures (birth certificate, death certificate, citizenship, marriage
registration, etc.).

## Roles

| Role   | Capabilities |
|--------|--------------|
| **User (citizen)** | Register/login, search the document requirement guide, browse verified lawyers, send consultation requests, track request status |
| **Lawyer** | Register with license & specialization (goes to "pending" until approved), manage profile, view/accept/decline consultation requests |
| **Admin** | Approve/reject lawyer applications, manage user accounts (activate/ban), full CRUD on the document requirement guide, view platform stats |

## Folder Structure

```
legal-assistant-nepal/
├── admin/                 Admin-only pages (require_role('admin'))
│   ├── dashboard.php
│   ├── manage_lawyers.php
│   ├── manage_users.php
│   ├── manage_documents.php
│   └── document_form.php
├── lawyer/                 Lawyer-only pages (require_role('lawyer'))
│   ├── dashboard.php
│   ├── profile.php
│   └── consultations.php
├── user/                   Citizen-facing pages
│   ├── dashboard.php
│   ├── search_documents.php   (public — no login required)
│   ├── document_details.php   (public — no login required)
│   ├── book_consultation.php
│   └── my_consultations.php
├── auth/
│   ├── register.php        Single form, role toggle (user / lawyer)
│   ├── login.php            Unified login, redirects by role
│   └── logout.php
├── config/
│   ├── config.php           Site constants, session bootstrap
│   └── database.php         PDO connection (edit credentials here)
├── includes/
│   ├── header.php           <head> + role-aware navigation
│   ├── footer.php
│   └── functions.php         clean(), redirect(), require_role(), flash messages
├── assets/
│   ├── css/style.css
│   ├── js/script.js
│   └── images/
├── database/
│   └── legal_assistant.sql   Full schema + seed data
└── index.php                 Public homepage
```

## Setup

1. **Create the database.** Import the schema:
   ```
   mysql -u root -p < database/legal_assistant.sql
   ```
   This creates the `legal_assistant_np` database, all tables, sample
   document-requirement entries, and a default admin account.

2. **Configure the connection.** Edit `config/database.php` with your MySQL
   host/username/password if different from the defaults (`root` / empty
   password / `localhost`).

3. **Set the base path.** In `config/config.php`, update `BASE_URL` to match
   the folder your project lives in (e.g. `/legal-assistant-nepal` if using
   XAMPP's `htdocs`, or `''` if served from the web root).

4. **Serve the project** with Apache/Nginx + PHP (e.g. XAMPP, WAMP, or
   `php -S localhost:8000` from the project root for quick local testing).

5. **Log in as admin:**
   - Email: `admin@legalnepal.com`
   - Password: `Admin@123`
   - **Change this password immediately** after first login (update it
     directly in the `users` table with a new `password_hash()` value, since
     an admin profile-edit page isn't included in this starter build).

## How the roles connect

- Anyone can register at `/auth/register.php`, choosing **"I need legal
  help"** (creates a `user` row) or **"I am a Lawyer"** (creates a `user`
  row + a `lawyer_profiles` row with `approval_status = 'pending'`).
- Lawyers **cannot log in with full access** until an admin approves them
  from `/admin/manage_lawyers.php` — login is blocked with a clear message
  while pending or after rejection.
- Once approved, the lawyer appears in `/user/book_consultation.php` and on
  the homepage's "Verified Professionals" section.
- Users search `/user/search_documents.php` (MySQL `FULLTEXT` search) freely,
  without needing an account — this is the public "hook" feature that can
  drive signups.
- Consultation requests flow: **user submits → lawyer accepts/declines →
  user sees lawyer's phone number once accepted → lawyer marks completed.**

## Notes / Next Steps for Production

- Add CSRF tokens to all forms before deploying publicly.
- Add rate-limiting / captcha on login and registration.
- Add payment gateway integration (eSewa / Khalti are common in Nepal) if
  consultations should be paid upfront rather than settled directly with
  the lawyer.
- Add file upload handling for the lawyer's license document
  (`lawyer_profiles.license_doc` column is already reserved for this).
- Consider HTTPS + `session.cookie_secure` in production.
