# BakeSphere ERP

**Bakery and pastry operations management built with Laravel.**

BakeSphere ERP is a web-based ERP prototype for managing day-to-day bakery operations in one place. It brings together point-of-sale billing, product and ingredient inventory, supplier records, staff scheduling, reporting, and configurable shop settings.

## Key features

- Role-based authentication for Admin, Cashier, and Staff users
- Dashboard with sales, product, inventory, and staff activity summaries
- Product catalogue and ingredient inventory with recipe-based stock tracking
- Supplier management
- POS order creation, payment recording, and printable 58 mm / 80 mm receipts
- Automatic product and ingredient stock adjustments when orders are placed
- Staff records and production task scheduling with a Gantt-style view
- Sales, product, inventory, and staff activity reports
- Shop appearance and receipt settings
- Responsive interface built with Blade templates, CSS, and vanilla JavaScript

## Technology stack

| Area | Technology |
| --- | --- |
| Backend | PHP 8.2+, Laravel 12 |
| Database | MySQL |
| Persistence | Laravel Eloquent ORM |
| Views | Blade, HTML |
| Frontend | CSS, vanilla JavaScript |
| Dependency management | Composer |

## MVC architecture

The project follows Laravel's MVC conventions:

- **Models** in `app/Models` represent users, products, orders, inventory, suppliers, staff, and settings. Eloquent models handle database relationships and persistence.
- **Views** in `resources/views` are Blade templates for the dashboard, POS, inventory, products, suppliers, staff, reports, and settings.
- **Controllers** in `app/Http/Controllers` handle requests and application workflows, including authentication, orders, inventory, reporting, and settings.
- **Routes** in `routes/web.php` connect URLs to controllers and apply authentication and role middleware.

## User roles

| Role | Main capabilities |
| --- | --- |
| **Admin** | Dashboard, POS and orders, product and supplier management, inventory, staff and task management, reports, and settings |
| **Cashier** | POS billing and order workflows |
| **Staff** | Inventory and order views relevant to daily bakery operations |

Access to protected pages and actions is enforced with authentication and role middleware.

## Installation and setup

### Requirements

- PHP 8.2 or newer
- Composer
- MySQL

### Steps

1. Clone the repository and enter the Laravel project directory:

   ```bash
   git clone <repository-url> BakeSphere_ERP
   cd BakeSphere_ERP
   ```

2. Install PHP dependencies:

   ```bash
   composer install
   ```

3. Create a local environment file. In Windows PowerShell:

   ```powershell
   Copy-Item .env.example .env
   ```

   On macOS or Linux:

   ```bash
   cp .env.example .env
   ```

4. Create an empty local MySQL database:

   ```sql
   CREATE DATABASE bakesphere CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

5. Edit `.env` with your local database connection and set a unique `DEMO_ACCOUNT_PASSWORD` of at least 12 characters. Keep `.env` private; do not commit it or reuse the demo password in production.

6. Generate the local application key and initialize the empty local database with demo data:

   ```bash
   php artisan key:generate
   php artisan migrate --seed
   ```

   Run migrations and seeding only against a database you intend to initialize.

7. Start the development server:

   ```bash
   php artisan serve
   ```

8. Open [http://127.0.0.1:8000](http://127.0.0.1:8000).

### Local demo accounts

The seeder creates these local-only accounts:

- `admin@bakesphere.test` — Admin
- `cashier@bakesphere.test` — Cashier
- `staff@bakesphere.test` — Staff

All use the `DEMO_ACCOUNT_PASSWORD` configured in your local `.env`. These accounts and their password are for local development only. Do not deploy seeded demo accounts or use the demo password in a production environment.

## Screenshots

Screenshots are not included yet. Add sanitized captures here (for example, the dashboard, POS, inventory, and reports) before publishing. Do not include real customer, staff, or database information.

## Academic project information

BakeSphere ERP was developed for **CIT210 – Enterprise Software Development**. The project applies enterprise software concepts through a Laravel MVC application with role-based access and bakery operations workflows.
