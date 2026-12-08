# CampusCare — Campus Cleaning Management System

CampusCare is a Laravel 10, Blade, Bootstrap 5 and MySQL application for campus cleaning requests and operations. It includes three server-authorized account roles: Administrator, Cleaning Staff and Campus User. The interface uses a responsive light theme with purple and soft-pink accents.

## Features by role

### Administrator

- Dashboard counts for tasks, submitted/assigned/rejected requests, overdue items, and recent work
- Cleaning task CRUD, search, filtering by location/category/staff/priority/status/date, and pagination
- Review campus requests; reject with a reason or approve, choose priority and schedule, and assign a staff member
- Approval creates one linked task inside a transaction; the request's unique task relation prevents duplicates
- Create/edit/deactivate staff accounts and see retained assignment history
- Manage campus locations and cleaning categories; in-use entries cannot be deleted and can instead be deactivated
- Enable or disable the standard Low, Medium, High, and Urgent priority levels
- Filtered task reports and CSV export with formula-injection protection

### Cleaning Staff

- See only tasks assigned to the signed-in staff account; filter by status and dates
- Change status only through `Pending → In Progress → Completed`
- Add completion remarks; task and originating request progress stay synchronized
- Cannot edit task assignment fields or access another staff member's task

### Campus User

- Public registration creates only a campus-user role
- Submit a cleaning request and track its private status, admin remarks, assignment, schedule and completion remarks
- Requests must be reviewed by an admin before a cleaning task is created

Passwords are hashed by Laravel. Login, registration, logout and all state-changing forms use Laravel session/CSRF protections. Admin/staff accounts cannot self-register.

## Requirements

- Laragon with PHP 8.1+ and MySQL/MariaDB
- Composer
- A MySQL database named `campus_cleaning`

## Laragon setup (Windows)

1. Start **Apache** and **MySQL** in Laragon.
2. Create database `campus_cleaning` in HeidiSQL/phpMyAdmin (charset `utf8mb4`, collation `utf8mb4_unicode_ci`). The database may already exist if the migration setup has been run.
3. Confirm `.env` has your local settings. Typical Laragon defaults are:

   ```dotenv
   APP_NAME=CampusCare
   APP_URL=http://campus-cleaning.test
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=campus_cleaning
   DB_USERNAME=root
   DB_PASSWORD=
   ```

   Use your actual database password if it is not blank. Never share `.env` or commit passwords.

4. In Laragon Terminal, from `C:\laragon\www\campus-cleaning`, install dependencies and prepare the schema/catalog:

   ```bat
   composer install
   php artisan key:generate
   php artisan migrate
   php artisan db:seed
   ```

   If `composer` or `php` is not recognized in Windows CMD, run Composer through Laragon's PHP directly (update the PHP folder name if yours differs):

   ```bat
   C:\laragon\bin\php\php-8.1.10-Win32-vs16-x64\php.exe C:\laragon\bin\composer\composer.phar install
   C:\laragon\bin\php\php-8.1.10-Win32-vs16-x64\php.exe artisan key:generate
   C:\laragon\bin\php\php-8.1.10-Win32-vs16-x64\php.exe artisan migrate
   C:\laragon\bin\php\php-8.1.10-Win32-vs16-x64\php.exe artisan db:seed
   ```

5. Create or promote an administrator interactively. The password is entered as a hidden prompt and is not stored in source code. To prefill the requested account identity, pass its name and email; the password still stays hidden:

   ```bash
   php artisan campus:make-admin --name="Administrator" --email="admin@example.com"
   ```

6. Start and open the app:

   ```bash
   php artisan serve
   ```

   Visit `http://127.0.0.1:8000`. The public home page opens first, and signing out returns there. Alternatively, with Laragon auto virtual hosts, visit `http://campus-cleaning.test`.

7. Register a campus user through **Create a campus account** on the login screen. Admins add cleaning staff from **Staff → Add staff**. No demo passwords are included.

Optional clearly labelled sample tasks for trying dashboards and reports:

```bash
php artisan db:seed --class=DemoCleaningDataSeeder
```

These sample descriptions begin with `[DEMO]`; the normal `db:seed` only inserts campus locations and cleaning categories.

## Main navigation

- `/login`, `/register`
- `/dashboard` redirects signed-in roles to their matching dashboard
- Admin: `/admin/records`, `/admin/requests`, `/admin/staff`, `/admin/locations`, `/admin/categories`, `/admin/reports`
- Staff: dashboard task list; each task opens its assigned-task detail page
- Campus user: dashboard/My Requests and `/requests/create`

Role middleware checks every protected route. Hiding a menu item is not the access-control mechanism.

## Database design and workflow

`users` stores a role (`admin`, `staff`, or `campus_user`) and active flag. `campus_locations`, `cleaning_categories`, and `cleaning_priorities` are catalogs. `cleaning_requests` belongs to a requester, location, category, and optional suggested priority. `cleaning_records` optionally links to those normalized entities, an assigned staff user and one originating request. The original text columns remain for compatibility with any existing records; new records keep them synchronized for display and reporting.

Request progression is `Submitted → Assigned → In Progress → Completed`, or `Submitted → Rejected`. The approve action assigns a staff member and creates the associated task in one database transaction. Staff can only move their own task from Pending to In Progress to Completed. Deleting a task originating from a campus request is blocked to preserve request history.

## Tests and checks

The feature tests cover record CRUD and validation, database-driven dashboard counts, registration role limits, request privacy, approval/unique task creation, staff authorization and task status progression.

```bash
php artisan route:list
php artisan migrate:status
php artisan test
```

Tests use an in-memory SQLite database so they do not wipe or modify your MySQL development data. If `php artisan test` reports `could not find driver`, enable `extension=pdo_sqlite` in Laragon's `php.ini`, restart Laragon Terminal, and retry. The application itself continues to use MySQL from `.env`.

## Troubleshooting

- **`composer` not recognized:** use the full PHP + `composer.phar` command above, or open Laragon Terminal.
- **Unknown database:** create `campus_cleaning`, verify `.env`, then run `php artisan config:clear` and `php artisan migrate`.
- **Access denied:** update `DB_USERNAME`/`DB_PASSWORD` in `.env` to match Laragon MySQL.
- **Missing campus options:** run `php artisan db:seed` to add the initial locations/categories.
- **No admin login yet:** run `php artisan campus:make-admin` after migrations.
- **Changed `.env` but Laravel still uses old values:** run `php artisan config:clear`.

## GitHub submission

Commit application source, migrations, seeders, tests and this README. Keep `.env`, `vendor/`, logs, and local database files out of Git. The `.env.example` contains placeholders; copy it to `.env` and generate an app key on another machine.
