# AUTOCARE – Vehicle Service Management System

**Tagline:** Your Vehicle, Our Responsibility

A PHP 8 and MySQL web application for managing vehicle service appointments. It has three roles: customer, mechanic and administrator.

## 1. Technology

- PHP 8.1+ (recommended: PHP 8.2 or newer)
- MySQL 8.0+ or a compatible MariaDB version supplied by XAMPP
- Apache (XAMPP)
- PDO MySQL extension, mbstring extension
- HTML5, CSS3, JavaScript
- Bootstrap 5.3.3 loaded from jsDelivr CDN

The application uses server-rendered PHP pages. AJAX and file uploads are not required and are not implemented.

## 2. XAMPP installation

1. Install and open XAMPP.
2. Start **Apache** and **MySQL** from the XAMPP Control Panel.
3. Extract the project folder named `vehicle-service-management` into `C:\\xampp\\htdocs\\`.
4. Confirm the application entry file exists at:
   `C:\\xampp\\htdocs\\vehicle-service-management\\public\\index.php`
5. Open phpMyAdmin at `http://localhost/phpmyadmin/`.
6. Select the **Import** tab.
7. Import `database/schema.sql` first. **Warning:** this script drops and recreates the five project tables. Back up any existing project data before importing or re-importing it.
8. Import `database/seed.sql` second.
9. Open `config/database.php` and confirm the host, database name, username and password match your local MySQL setup:
   - Host: `127.0.0.1`
   - Database: `vehicle_service_db`
   - Username: `root`
   - Password: empty by default in a standard local XAMPP installation
10. If your project is installed at a different URL path, update `BASE_URL` in `config/database.php`.
11. Visit `http://localhost/vehicle-service-management/public/`.

For a non-default MySQL password, change `DB_PASS` in `config/database.php`. Do not commit real production credentials to a public repository. For deployment, use environment-specific configuration and a restricted database user.

## 3. Demo accounts

The seed script creates these accounts. The demo password for all seeded accounts is `password`.

| Role | Email | Demo password |
|---|---|---|
| Admin | `admin@autocare.test` | `password` |
| Mechanic | `daniel@autocare.test` | `password` |
| Mechanic | `oliver@autocare.test` | `password` |
| Customer | `emma@example.test` | `password` |
| Customer | `noah@example.test` | `password` |

**Demo-only warning:** the seeded password is intentionally simple for classroom testing. Change or remove these accounts before any public deployment. New customer registrations require a password of 10–72 bytes. Admin-created mechanic passwords require at least 10 characters and are hashed using PHP `password_hash()`.

## 4. Roles and features

### Public
- Home page and service catalogue
- Customer registration
- Unified login and POST-only logout

### Customer
- Dashboard and profile update
- Add, edit and list own vehicles
- Delete own vehicle only if it has no appointments
- Book a service for an owned vehicle
- View own appointments and cancel Pending appointments
- View completed service history and repair costs

### Mechanic
- Dashboard with assigned job counts
- View only jobs assigned to the signed-in mechanic
- Progress a job through Pending → Approved → In Progress → Completed
- Add repair description and labour cost on completion
- Final cost is calculated on the server as service price + labour cost

### Administrator
- Dashboard with live customer, mechanic and appointment counts and current-calendar-month completed-job revenue
- Search/filter user accounts and create mechanic accounts
- Add, edit, list and delete service catalogue entries
- Search appointments by customer, registration, brand, service, status, date range and mechanic
- Assign mechanics and approve/cancel eligible appointments
- Print-friendly vehicle service history and revenue reports

## 5. Database structure

The database is `vehicle_service_db` and contains five tables:

- `users`
- `vehicles`
- `services`
- `appointments`
- `service_records`

Foreign keys use restrictive deletion rules to protect appointment and service history. The `service_records.appointment_id` column is unique, so each appointment can have at most one completion record.

## 6. Security controls implemented

- PDO prepared statements for SQL values; dynamic filter columns are selected from fixed server-side allowlists.
- Password hashing and verification using `password_hash()` and `password_verify()`.
- Session ID regeneration at login, HTTP-only and SameSite session cookies, strict session mode, idle timeout, and cookie-only session IDs.
- CSRF token generation and verification for state-changing POST forms, including login/registration and logout.
- Role checks on customer, mechanic and admin routes.
- Customer vehicle and appointment queries include owner filters.
- Mechanic job queries and updates include the logged-in mechanic ID.
- Mechanic assignment checks that the target user has the `mechanic` role.
- Output escaping through `htmlspecialchars()` helper `e()`.
- Server-side input validation for IDs, dates, email addresses, prices and other fields.
- Response headers: `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy` and a restrictive `Permissions-Policy`.

This is a coursework application, not a penetration-tested production service. It does not include login throttling/lockout, email verification, password reset, multi-factor authentication, audit logging, or a full Content Security Policy. Use HTTPS and a dedicated database account before any real deployment.

## 7. Phase 6 security and test verification checklist

Run these tests manually on your XAMPP installation. Mark a test as passed only after observing the expected result.

### A. Functional and CRUD tests
- [ ] Public home page and service catalogue load.
- [ ] Customer registration succeeds with valid details.
- [ ] Duplicate email registration is rejected.
- [ ] Invalid email and short/overlong passwords are rejected.
- [ ] Correct login redirects to the correct role dashboard.
- [ ] Incorrect login displays a generic error.
- [ ] Logout works using the POST logout control; direct GET to logout returns 405.
- [ ] Customer can create, view, update and delete an eligible vehicle.
- [ ] Vehicle deletion is blocked when appointment/history rows exist.
- [ ] Customer can book a future appointment for an owned vehicle.
- [ ] Booking rejects another customer's vehicle ID and unknown service IDs.
- [ ] Customer can cancel only a Pending appointment.
- [ ] Mechanic sees only assigned jobs and can complete a valid status progression.
- [ ] Completed service record stores repair description, labour cost and calculated final cost.
- [ ] Admin can create a mechanic and duplicate emails are rejected.
- [ ] Admin can add/edit services; deleting a referenced service is blocked.
- [ ] Admin can assign a real mechanic, approve Pending and cancel eligible appointments.
- [ ] Reports match the underlying service_records data.

### B. Relationship and authorization tests
- [ ] Customer A cannot view/edit/delete Customer B's vehicle by changing the URL ID or POST ID.
- [ ] Customer A cannot view or cancel Customer B's appointment.
- [ ] Mechanic A cannot open or update a job assigned to Mechanic B.
- [ ] A customer cannot open mechanic or admin URLs.
- [ ] A mechanic cannot open customer or admin-only URLs.
- [ ] An unauthenticated visitor cannot open any protected dashboard or module.
- [ ] A non-mechanic account cannot be assigned to an appointment.
- [ ] Foreign-key restrictions prevent deleting users/services/vehicles with related history.

### C. Security tests
- [ ] Try SQL injection strings such as `' OR 1=1 --` in login and search fields; they must be treated as ordinary input.
- [ ] Enter HTML/JavaScript payloads such as `<script>alert(1)</script>` in names, notes and descriptions; they must display as text, not execute.
- [ ] Submit a state-changing form without its CSRF token; the request must be rejected with HTTP 419.
- [ ] Try changing appointment/vehicle IDs in forms and URLs; ownership checks must block access.
- [ ] Try GET requests against logout and other state-changing endpoints; mutations must not occur.
- [ ] Try invalid IDs, negative costs, malformed dates, overlong strings and unknown status values; validation must reject them.
- [ ] Inspect browser cookies: session cookie should be HttpOnly and SameSite=Lax; Secure is set when HTTPS is used.
- [ ] Confirm response headers include nosniff, frame denial and Referrer-Policy.

### D. Browser compatibility
- [ ] Latest Chrome or Edge
- [ ] Latest Firefox
- [ ] Safari, if available
- [ ] Verify login, forms, navigation, tables, modal/alert controls and print dialog in each available browser.

### E. Responsive viewport checks
Use browser developer tools and test at each width:
- [ ] 360px (small mobile)
- [ ] 375px and 390px (common mobile)
- [ ] 576px
- [ ] 768px (tablet)
- [ ] 992px
- [ ] 1200px
- [ ] 1440px
- [ ] 1920px

Check no unintended horizontal page overflow, readable text, usable navigation, appropriately scrolling tables, and buttons/inputs that remain usable.

### F. HTML, CSS and accessibility
- [ ] Validate representative public, customer, mechanic and admin pages with the W3C Nu HTML Checker.
- [ ] Validate CSS with the W3C CSS Validation Service.
- [ ] Check one H1 per page, logical heading order, semantic landmarks and unique input IDs.
- [ ] Every form control has a visible label or accessible name.
- [ ] Keyboard-only navigation has visible focus and a working skip link.
- [ ] Buttons and links have meaningful names; status is not communicated by colour alone.
- [ ] Text contrast is sufficient and browser zoom to 200% remains usable.
- [ ] Tables have header cells and are wrapped responsively.
- [ ] Print reports hide navigation/forms and display legible table borders and values.

## 8. Known limitations

- No AJAX/fetch workflow is included; forms submit using normal HTTP requests.
- No file upload feature is included.
- No automated PHPUnit, browser automation, HTML validator or CSS validator suite is bundled.
- The application has not been run against the user's local XAMPP database in this development environment. The PHP syntax check is not proof of database or browser integration.
- The seed script is for a clean classroom database and is not an incremental migration.
- There is one service per appointment; multiple services require a junction table.
- A mechanic's repair description and labour cost are persisted when the job is completed, not as draft fields during earlier status transitions.
- Appointment scheduling does not prevent two customers booking the same time slot; no workshop capacity/calendar conflict engine is implemented.
- No email notifications, password reset, email verification, payment processing, or customer self-service account deletion.
- Revenue reports use the `completed_at` date and the stored final cost; they are operational summaries, not accounting/tax reports.
- Bootstrap CSS is loaded from a CDN, so the browser needs internet access for those styles unless Bootstrap is hosted locally.

## 9. Third-party resources and references

- Bootstrap 5.3.3: https://getbootstrap.com/
- Bootstrap CDN distribution: https://www.jsdelivr.com/
- PHP documentation: https://www.php.net/docs.php
- MySQL documentation: https://dev.mysql.com/doc/
- OWASP Cheat Sheet Series: https://cheatsheetseries.owasp.org/

## 10. AI-use declaration

AI assistance was used to help draft and review portions of the application source code and README. The project team must review, understand, test and take responsibility for all submitted code and must follow the university's academic integrity and AI-use disclosure rules.


## 11. Phase 6 audit findings and fixes

The source review identified and corrected these concrete issues before packaging:

1. **Seed authentication data:** the previous example bcrypt string did not verify against the documented `password` demo credential. `database/seed.sql` now contains a PHP-generated `PASSWORD_DEFAULT` hash, and `password_verify('password', hash)` was checked successfully.
2. **Vehicle form syntax:** simplifying dead conditional branches exposed missing closing braces in the add/edit vehicle handlers. Both files were corrected and included in the final PHP syntax check.
3. **Password length:** registration previously accepted passwords up to 4096 bytes. Because the default PHP password algorithm may be bcrypt, registration and login input are now bounded at 72 bytes; registration requires at least 10 bytes.
4. **Session hardening:** URL-based session IDs are explicitly disabled, and common response security headers are added.
5. **Appointment filter validation:** invalid dates, impossible date values, reversed date ranges and unknown status filters now produce a validation error rather than being silently ignored.
6. **Dead code:** unreachable branches in customer add/edit vehicle pages were removed.

### Verification performed during packaging

- PHP CLI syntax check: all 28 PHP files passed with zero syntax errors.
- Seed password check: the documented demo password successfully verifies against the updated seed hash.
- Static source review: all detected POST forms include CSRF field generation; customer vehicle and appointment queries apply owner constraints; mechanic job reads and updates constrain by assigned mechanic ID; SQL values use PDO prepared statements.
- Not performed here: live XAMPP/MySQL integration, real browser compatibility, responsive viewport inspection, W3C HTML/CSS validation, assistive-technology testing or an independent penetration test. Complete these manually using the checklist above.
