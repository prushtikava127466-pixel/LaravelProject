# Medical Equipment Calibration Management System

A beginner friendly college project built with Laravel 12, PHP 8.2+, MySQL, Blade and plain CSS. It helps a biomedical equipment office keep calibration records and see which instruments need attention.

## Features

- Dashboard counts for total, overdue, due soon and not due equipment.
- Full create, view, update and delete workflow for calibration records.
- Search by equipment, asset or serial number, department, and technician.
- Filter for items overdue or due within the next 30 days.
- Validation for unique asset numbers, past or current last-calibration dates, and a next-due date after the last calibration date.
- Status labels, delete confirmation, field-level errors, responsive layout, and a custom medical-equipment header photo.
- Optional sample records for a quick first look at the dashboard.
- Admin sign-in, a payment register, manual payment confirmation, and online receipts that can be printed or saved as PDF from the browser.

## Milestone 1: Project plan

### Problem and scope

Medical equipment needs a visible calibration schedule so staff can find the latest calibration details and identify equipment that needs service. This project stores one record per piece of equipment. It covers record entry, maintenance, search, and due-date visibility. It does not track patients, perform calibration, or send reminders.

### Modules

1. **Dashboard:** summary counts and the next six records due.
2. **Record management:** add, list, edit, and delete calibration records.
3. **Search and due filter:** search common record fields and show overdue or 30-day due items.
4. **Validation:** required fields, unique asset number, valid date order, and allowed result values.

### Database table: `calibration_records`

| Column | Type | Rule |
| --- | --- | --- |
| `id` | bigint, primary key | Automatically generated |
| `equipment_name` | varchar(150) | Required |
| `asset_number` | varchar(80) | Required and unique |
| `department` | varchar(120) | Required |
| `last_calibration_date` | date | Required and cannot be in the future |
| `next_due_date` | date, indexed | Required and after last calibration date |
| `calibration_result` | varchar(40) | Required: Pass, Pass with Adjustment, or Fail |
| `responsible_technician` | varchar(150) | Required |
| `remarks` | text, nullable | Optional |
| `fee_amount` | decimal(10,2) | Required calibration service fee in INR; starts unpaid |
| `payment_status` | varchar(20) | `pending` until an admin confirms; then `paid` |
| `receipt_number` | varchar(40), nullable | Unique number assigned at payment confirmation |
| `paid_at` | timestamp, nullable | Time the administrator confirmed receipt |
| `created_at`, `updated_at` | timestamps | Managed by Laravel |

The status is calculated from `next_due_date`: before today is **Overdue**, today through the next 30 days is **Due Soon**, and later is **Not Due**.

### Pages and navigation

- **Overview (`/`)** — photo header, summary cards, and next due equipment.
- **Equipment records (`/records`)** — searchable table, due filter, and edit/delete actions.
- **Add record (`/records/create`)** — labeled form with validation messages.
- **Edit record (`/records/{record}/edit`)** — same form populated with current values.
- **Admin sign-in (`/admin/login`)** — private access to administration screens.
- **Admin overview (`/admin`)** — record and payment totals with pending items.
- **Payment register (`/admin/payments`)** — search, filter, confirm payment, and open paid receipts.
- **Receipt (`/admin/receipts/{record}`)** — online receipt with a Print / Save as PDF button.

## Run on Windows with Laragon

### 1. Start Laragon

Install Laragon with PHP 8.2 or newer and MySQL, then start **Apache** and **MySQL** from Laragon. Open Laragon Terminal so its PHP and Composer are available.

### 2. Unzip the project

Extract the ZIP into Laragon's web folder. The project folder should be:

```text
C:\laragon\www\calibration-management-system
```

If Windows extracted an extra parent folder, move the inner `calibration-management-system` folder into `C:\laragon\www`.

### 3. Install Laravel packages

In Laragon Terminal, go to the project folder and install the dependencies:

```powershell
cd C:\laragon\www\calibration-management-system
composer install
```

### 4. Create the database

Open HeidiSQL from Laragon (Menu → MySQL → HeidiSQL), connect to the local MySQL server, and create a database named:

```text
calibration_management
```

The default Laragon MySQL username is commonly `root` with a blank password. If yours differs, use your own MySQL credentials in the next step.

### 5. Configure the app

Copy the sample environment file and open `.env` in a text editor:

```powershell
Copy-Item .env.example .env
notepad .env
```

Confirm these values match your MySQL setup:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=calibration_management
DB_USERNAME=root
DB_PASSWORD=
```

Save and close `.env`, then generate the app key:

```powershell
php artisan key:generate
```

### 6. Create tables and sample records

```powershell
php artisan migrate --seed
```

This creates the tables, adds six sample records, and creates the local admin account. To reset the database and add the sample records again later, use `php artisan migrate:fresh --seed` (this deletes the existing project data).

Default local admin sign-in:

```text
Email: admin@calibration.local
Password: ChangeMe123!
```

Change `ADMIN_PASSWORD` in `.env` and run `php artisan db:seed` to set your own password. Do not use the sample password for a public deployment.

### 7. Open the project

Run the local development server:

```powershell
php artisan serve
```

Open `http://127.0.0.1:8000` in your browser. Select **Admin sign in** to enter the default local credentials above. Keep the terminal window open while using the app; press `Ctrl+C` to stop the server.

## Confirm a payment and print its receipt

1. Sign in as an administrator and open **Admin → Payment register**.
2. After you verify a payment outside the app, select **Confirm payment** for its record.
3. The app records the confirmation time and a unique receipt number, then opens the receipt online.
4. Select **Print / Save as PDF**. In the browser print window, choose **Save as PDF** as the destination.

This college project records manual confirmation; it does not charge a card or connect to a payment gateway.

## Useful project files

- `routes/web.php` — page routes.
- `app/Http/Controllers/CalibrationRecordController.php` — dashboard, search, CRUD, and validation logic.
- `app/Http/Controllers/AdminController.php` — admin overview, payment confirmation, and receipts.
- `app/Http/Controllers/AdminLoginController.php` — admin session sign-in and sign-out.
- `app/Models/CalibrationRecord.php` — record fields and due-status calculation.
- `database/migrations/` — MySQL table definition.
- `database/seeders/DatabaseSeeder.php` — sample records.
- `resources/views/` — Blade pages and forms.
- `public/css/app.css` — responsive visual design.
- `public/images/calibration-lab.png` — dashboard header photo.

## Notes

This is a local college project starter and has no sign-in or user roles. The sample records are fictional. The interface uses a white, black, and neutral palette with color reserved for calibration status.
