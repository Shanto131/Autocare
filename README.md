# AUTOCARE – Vehicle Service Management System

**Your Vehicle, Our Responsibility.**

AUTOCARE is a web application for a car workshop. Customers register their vehicles and book services, mechanics work through the jobs assigned to them, and the administrator manages users, the service catalogue, appointments, reports and messages from the Contact page.

## 1. Technology

| Part | Technology |
|---|---|
| Server | PHP 8.1 or newer (8.2 recommended), Apache (XAMPP) |
| Database | MySQL 8 or MariaDB (XAMPP), accessed with PDO |
| Front end | HTML5, CSS3, JavaScript, Bootstrap 5.3.3 (loaded from the jsDelivr CDN) |

Pages are built on the server with PHP. The PHP logic, the HTML templates, the CSS and the JavaScript are kept in separate files (see section 5).

## 2. Installation (XAMPP)

1. Copy the project folder into `C:\xampp\htdocs\`. The folder can have any name, for example `C:\xampp\htdocs\autocare`.
2. Open the XAMPP Control Panel and start **Apache** and **MySQL**.
3. Open phpMyAdmin at `http://localhost/phpmyadmin/` and use the **Import** tab:
   1. Import `database/schema.sql` (creates the database `vehicle_service_db` and its tables).
   2. Import `database/seed.sql` (demo accounts and example data).

   **Warning:** `schema.sql` deletes the AUTOCARE tables and creates them again, so all data in them is lost.
   **Already have the database from an older version?** Import only `database/migrations/001_add_contact_messages.sql`. It adds the table for the Contact page and keeps your data.
4. Check the database login in `config/database.php`. A standard XAMPP installation uses host `127.0.0.1`, user `root` and an empty password.
5. Open `http://localhost/autocare/` (use your folder name). It opens the website in the `public` folder.

The web address of the `public` folder is detected automatically. If it does not work on another server, set `BASE_URL_OVERRIDE` in `config/app.php`, for example `'/autocare/public'`.

## 3. Demo accounts

The password for every demo account is `password`.

| Role | Email |
|---|---|
| Administrator | `admin@autocare.test` |
| Mechanic | `daniel@autocare.test` |
| Mechanic | `oliver@autocare.test` |
| Customer | `emma@example.test` |
| Customer | `noah@example.test` |

These passwords are for classroom testing only. Change or remove the demo accounts before putting the site online. New customers need a password of 10–72 characters.

## 4. Features

### Visitors
- Home, About, Services and Contact pages
- Contact form: the message is saved for the administrator
- Customer registration and one login page for all roles

### Customer
- Dashboard with vehicle and appointment counts
- Add, edit and list own vehicles; delete a vehicle that has no appointments
- Book a service for an own vehicle (date must be in the future)
- View own appointments and cancel them while they are Pending
- Service history with repair descriptions and costs
- Change name and email address

### Mechanic
- Dashboard with job counts per status
- Sees only the jobs assigned to them
- Moves a job step by step: Pending → Approved → In Progress → Completed
- Enters the repair description and labour cost when completing a job; the final cost (service price + labour) is calculated on the server

### Administrator
- Dashboard with customers, mechanics, appointments and this month's revenue
- Search and filter user accounts, create mechanic accounts
- Add, edit and delete services (a service used by appointments cannot be deleted)
- Search appointments by customer, registration, brand, service, mechanic, status and date; assign mechanics; approve or cancel appointments
- Print-friendly revenue report and vehicle service history report
- Read, mark and delete messages from the Contact page

## 5. Project structure

```
autocare/
├── index.php                    Opens the website (redirects to public/)
├── config/
│   ├── app.php                  Settings: time zone, contact email, web address
│   └── database.php             Database login and connection (getPDO)
├── includes/                    PHP code shared by all pages
│   ├── bootstrap.php            Loads everything below; the first line of every page
│   ├── helpers.php              Escaping, reading input, validation, formatting
│   ├── session.php              Secure session and security headers
│   ├── csrf.php                 Form tokens against cross-site request forgery
│   ├── auth.php                 Login, logout and role checks
│   ├── view.php                 render() and other helpers for templates
│   └── vehicle-form.php         Checks shared by "Add vehicle" and "Edit vehicle"
├── templates/                   The HTML of every page (no database code)
│   ├── layout/                  Header, navigation bar, flash message, footer
│   ├── partials/                Reusable pieces, e.g. the list of form errors
│   ├── public/                  Home, About, Services, Contact, Login, Register
│   ├── customer/                Customer pages
│   ├── mechanic/                Mechanic pages
│   └── admin/                   Administrator pages
├── public/                      The pages opened in the browser
│   ├── index.php, about.php, services.php, contact.php, login.php, register.php, logout.php
│   ├── customer/                dashboard, vehicles, add-vehicle, edit-vehicle, book-service, appointments, history, profile
│   ├── mechanic/                dashboard, assigned-jobs, update-job
│   ├── admin/                   dashboard, users, services, appointments, reports, messages
│   └── assets/
│       ├── css/                 base.css, dark-theme.css, print.css
│       │   └── pages/           Styles for single pages
│       └── js/                  app.js
│           └── pages/           JavaScript for single pages
└── database/
    ├── schema.sql               Tables
    ├── seed.sql                 Demo data
    └── migrations/              Updates for an existing database
```

### How a page works

Every page in `public/` follows the same steps. Example: `public/customer/vehicles.php`

1. `require_once .../includes/bootstrap.php` loads the settings, helpers and session.
2. `requireRole('customer')` lets only logged-in customers in.
3. If the Delete button was pressed, it checks the form token and deletes the vehicle.
4. It reads the customer's vehicles from the database.
5. `render('customer/vehicles', [...])` shows the header, `templates/customer/vehicles.php` and the footer.

### CSS and JavaScript

| File | Used for |
|---|---|
| `css/base.css` | Shared design: colours, navigation bar, buttons, cards, forms, tables, footer |
| `css/dark-theme.css` | Dark mode |
| `css/print.css` | Printing (hides navigation, buttons and forms) |
| `css/pages/marketing.css` | Headings and sections shared by the Home and About pages |
| `css/pages/home.css`, `about.css`, `services.css`, `contact.css` | Public pages |
| `css/pages/auth.css` | Login and registration |
| `css/pages/reports.css`, `messages.css` | Admin reports (with landscape printing) and messages |
| `js/app.js` | Light/dark theme switch and "Are you sure?" questions (`data-confirm`) |
| `js/pages/book-service.js` | The date picker does not offer past times |
| `js/pages/vehicle-form.js` | Registration numbers are typed in capitals |
| `js/pages/update-job.js` | Live preview of labour cost and final cost |
| `js/pages/contact.js` | Character counter for the message |
| `js/pages/reports.js` | "Print report" button |

Pages without their own styles or behaviour only use the shared files.

## 6. Database

The database `vehicle_service_db` has six tables:

| Table | Contents |
|---|---|
| `users` | Customers, mechanics and administrators (passwords are stored as hashes) |
| `vehicles` | Vehicles; each belongs to one customer |
| `services` | The service catalogue with prices |
| `appointments` | One service for one vehicle, with status and (optional) mechanic |
| `service_records` | Repair description, labour cost and final cost of a completed appointment (at most one per appointment) |
| `contact_messages` | Messages from the Contact page |

Foreign keys use `ON DELETE RESTRICT`, so users, vehicles and services that have appointments or history cannot be deleted by accident.

## 7. Security

- All SQL uses PDO prepared statements. Column names in search filters come from a fixed list in the code.
- Passwords are hashed with `password_hash()` and checked with `password_verify()`.
- Sessions: new session ID at login, HTTP-only and SameSite cookies, strict mode, cookie-only session IDs, logout after 30 minutes without activity.
- Every form that changes data has a CSRF token; logout only works with POST.
- Every page checks the role of the user. Customer pages only show the customer's own vehicles and appointments; mechanics only see their own jobs.
- All output is escaped with `e()` (`htmlspecialchars`) to prevent XSS.
- All input is validated on the server (IDs, dates, email addresses, amounts, text length, status values).
- Security headers: `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`, `Permissions-Policy`.
- `.htaccess` files block browser access to `config/`, `includes/`, `templates/` and `database/`.

## 8. Testing

All test cases below passed in a test run on PHP 8.3 and MariaDB 10.11 (December 2026). The pages were also checked in Google Chrome at desktop (1366 px) and mobile (390 px) widths, in light and dark mode.

| Area | Test | Expected result |
|---|---|---|
| Registration | Register with valid details / an existing email / a short password | Account created / "already exists" / error shown |
| Login | Log in as each role; wrong password | Correct dashboard opens; one general error message |
| Logout | Open `logout.php` directly in the address bar | 405 error; the Logout button works |
| Vehicles | Add, edit, delete a vehicle; delete a vehicle with appointments | Saved; the vehicle with history is not deleted |
| Booking | Book a future date; a past date; another customer's vehicle | Saved as Pending; both others are rejected |
| Cancelling | Cancel a Pending and an Approved appointment | Only the Pending one is cancelled |
| Mechanic jobs | Skip a status; complete without a description; complete correctly | Rejected; rejected; final cost = service price + labour |
| Admin | Create a mechanic, add/edit/delete a service, assign a mechanic, approve, filter, reports | All work; a service in use cannot be deleted |
| Contact | Send a message; send an empty form | Saved and shown to the admin; errors shown |
| Access control | Open another customer's vehicle or another mechanic's job by changing the ID in the address; open admin pages as a customer | 404 / 403 |
| CSRF | Send a form without its token | Rejected with 419 |
| SQL injection | Enter `' OR 1=1 --` in the login and search fields | Treated as normal text |
| XSS | Enter `<b>text</b>` in appointment notes | Shown as text, not as HTML |
| JavaScript | Theme switch, delete confirmations, cost preview, date picker, character counter, print button | All work; no errors in the browser console |

## 9. Known limitations

- Login attempts are not limited, and there is no email verification or password reset.
- Two customers can book the same time slot; there is no workshop calendar.
- An appointment has exactly one service.
- No email notifications or online payment.
- Bootstrap and the photos are loaded from the internet, so the design needs an internet connection.
- Revenue reports are summaries of completed jobs, not accounting documents.

## 10. Third-party resources

- Bootstrap 5.3.3: https://getbootstrap.com/ (via https://www.jsdelivr.com/)
- Photos: Unsplash (https://unsplash.com/)
- PHP documentation: https://www.php.net/docs.php
- MySQL documentation: https://dev.mysql.com/doc/
- OWASP Cheat Sheet Series: https://cheatsheetseries.owasp.org/

## 11. AI-use declaration

AI assistance was used to help draft, restructure and review parts of the source code and this README. The project team must review, understand, test and take responsibility for all submitted code and must follow the university's academic integrity and AI-use disclosure rules.
