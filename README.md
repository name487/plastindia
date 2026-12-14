# Greenmedia Online Order

A B2B online ordering platform for plastic products, built with **Laravel 12**. Customers browse the product catalogue, add items to a cart (as a guest or logged in), and place **Cash on Delivery** orders. Admins manage the catalogue, process orders, and attach order documents (Proforma Invoice, Invoice, Docket) for customers to download.

A versioned REST API (`/api/v1`) exposes the same catalogue, cart and order features for mobile or third-party clients.

---

## Features

### Storefront
- Product listing with category filter and search (by name, code, size, description)
- Cart that works for guests (session-based) and logged-in users; the guest cart is merged into the user's cart on login
- Box-based ordering: products have a `qty_per_box`, prices are per piece
- One-click checkout using the delivery address from the customer's profile (COD only)
- Order history, order details, order cancellation (until shipped)
- Download order documents (PI, Invoice, Docket) uploaded by the admin
- Profile management and password change
- Contact / enquiry form that emails the admin, with optional product selection
- Static pages: About, Privacy, Terms

### Customer accounts
- Registration with company name, GST number, mobile number, complete and delivery address
- Accounts stay inactive until the customer clicks the signed email-verification link (valid 24 hours)
- Forgot password: a new 6-digit password is generated and emailed

### Admin panel (`/admin`)
- Separate `admin` guard, `admins` table and session cookie
- Dashboard with product, category, order and customer counts
- Category CRUD
- Product CRUD with multiple image uploads
- Orders: filter by status, customer and date range; edit item quantities and unit prices (totals are recalculated); change status; upload a PDF or provide a link for PI, Invoice and Docket
- Customers: search, view orders, edit details, activate/deactivate

### REST API (`/api/v1`)
- Public: register, login, forgot password, email verification, categories, products
- Authenticated (`auth:api`): profile, change password, cart, orders

---

## Tech stack

| Layer | Technology |
|---|---|
| Backend | PHP 8.2+, Laravel 12 |
| Auth | Session guards (`web`, `admin`), token guard (`api`), Laravel Sanctum |
| Frontend | Blade templates, Tailwind CSS 3, Vite 7, Axios |
| Database | MySQL / MariaDB (SQLite works for local development) |
| Mail | SMTP |
| Hosting | Designed for shared hosting (cPanel / Plesk) |

---

## Pricing rules

- Line total = `unit_price × qty_per_box × quantity` (quantity is in boxes)
- Shipping: free when the subtotal is above **₹500**, otherwise **₹50**
- Order number format: `ORD-YYYYMMDD-XXXXXXXX`
- Order statuses: `pending` → `confirmed` → `shipped` → `delivered`, or `cancelled`

---

## Project structure

```
app/
├── Http/Controllers/
│   ├── Admin/          # Admin panel: auth, dashboard, categories, products, orders, users
│   ├── Api/V1/         # REST API controllers
│   ├── Auth/           # Customer login, register, verification, forgot password
│   └── *.php           # Storefront: home, cart, orders, profile, contact
├── Http/Middleware/    # SetAdminSessionCookie
├── Mail/               # ContactEnquiry, VerifyEmail, ResetPassword
├── Models/             # Admin, User, Category, Product, Cart, CartItem, Order, OrderItem
├── Services/           # CartService, OrderService (business logic)
└── Providers/
database/migrations/    # Schema
resources/views/        # Blade views (storefront, admin, auth, emails)
routes/
├── web.php             # Storefront routes
├── admin.php           # Admin routes (prefix /admin)
└── api.php             # API routes (prefix /api/v1)
public/documents/       # Uploaded order PDFs (pi/, invoice/, docket/)
storage/app/public/     # Product images (served via the storage symlink)
```

### Main tables

| Table | Purpose |
|---|---|
| `users` | Customers (company, GST, mobile, addresses, `is_active`) |
| `admins` | Admin accounts |
| `categories`, `products` | Catalogue (`products.images` is a JSON array) |
| `carts`, `cart_items` | Carts keyed by `user_id` or `session_id` |
| `orders`, `order_items` | Orders, with document file/link columns for PI, invoice and docket |

---

## Local setup

### Requirements
- PHP 8.2+ with the usual Laravel extensions (pdo_mysql, mbstring, openssl, fileinfo, gd)
- Composer 2
- Node.js 20+ and npm
- MySQL/MariaDB, or SQLite

### Install

```bash
git clone https://github.com/name487/plastindia.git
```

```bash
cd plastindia
```

```bash
composer install
```

```bash
npm install
```

```bash
cp .env.example .env
```

```bash
php artisan key:generate
```

Edit `.env` with your database and mail settings (see [Configuration](#configuration)), then:

```bash
php artisan migrate
```

```bash
php artisan storage:link
```

### Create an admin user

There is no admin seeder, so create the first admin with Tinker:

```bash
php artisan tinker --execute="App\Models\Admin::create(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => bcrypt('change-me')]);"
```

Then log in at `/admin/login`.

### Run

```bash
composer run dev
```

This starts the PHP server, queue listener, log viewer and Vite dev server together. The site is available at http://localhost:8000.

To build production assets:

```bash
npm run build
```

### Tests

```bash
composer test
```

---

## Configuration

Key `.env` variables:

| Variable | Description |
|---|---|
| `APP_NAME` | Site name (default `Greenmedia`) |
| `APP_URL` | Public URL; used in verification links |
| `DB_*` | Database connection |
| `MAIL_*` | SMTP settings for verification, password and contact emails |
| `ADMIN_EMAIL` | Recipient of contact-form enquiries |
| `ADMIN_SESSION_COOKIE` | Cookie name for admin sessions (defaults to `<app-name>-admin-session`) |
| `SESSION_DRIVER`, `CACHE_DRIVER`, `QUEUE_CONNECTION` | `file` / `file` / `sync` by default, suitable for shared hosting |
| `GOOGLE_RECAPTCHA_SECRET` | Optional, for the `ReChaptcha` validation rule |

---

## API overview

Base URL: `/api/v1`. Authenticated endpoints need an `Authorization: Bearer <token>` header; the token is returned by `POST /auth/login`.

| Method | Endpoint | Auth |
|---|---|---|
| POST | `/auth/register` | – |
| POST | `/auth/login` | – |
| POST | `/auth/forgot-password` | – |
| GET | `/auth/verify-email/{id}/{hash}` | signed URL |
| GET | `/categories` | – |
| GET | `/products`, `/products/{id}` | – |
| GET | `/user/me` | ✓ |
| POST | `/auth/logout`, `/auth/resend-verification`, `/auth/update-profile`, `/auth/change-password` | ✓ |
| GET / POST | `/cart`, `/cart/add` | ✓ |
| PATCH / DELETE | `/cart/update/{item}`, `/cart/remove/{item}` | ✓ |
| POST | `/cart/clear` | ✓ |
| GET / POST | `/orders` | ✓ |
| GET | `/orders/{id}` | ✓ |
| POST | `/orders/{id}/cancel` | ✓ |

> **Note:** the `api` guard uses the `jwt` driver and `User` implements `Tymon\JWTAuth\Contracts\JWTSubject`, but `tymon/jwt-auth` is not yet in `composer.json`. Install it (`composer require tymon/jwt-auth`, then `php artisan jwt:secret`) or switch the guard to Sanctum before using the API.

---

## Deployment

The app targets shared hosting. The root `.htaccess` rewrites all requests into `public/`, and assets are pre-built so Node.js is not needed on the server. See:

- [DEPLOYMENT.md](DEPLOYMENT.md) – full shared-hosting guide
- [SHARED-HOSTING-README.md](SHARED-HOSTING-README.md) and [SHARED-HOSTING-CHECKLIST.md](SHARED-HOSTING-CHECKLIST.md)
- [DOCUMENT_UPLOAD_GUIDE.md](DOCUMENT_UPLOAD_GUIDE.md) – how admins attach PI / Invoice / Docket documents

Production checklist:
- `APP_ENV=production`, `APP_DEBUG=false`, and a generated `APP_KEY`
- Make `storage/` and `bootstrap/cache/` writable
- Create `public/documents/{pi,invoice,docket}` and make them writable
- Run `php artisan migrate --force` and `php artisan storage:link`
- **Delete `shared-hosting-setup.php` from the server after setup.** It allows anyone to run migrations and regenerate the app key.
- Remove or protect the unauthenticated maintenance routes in `routes/web.php` (`/clear-cache`, `/route-cache`, `/config-cache`, `/view-clear`, `/storage-link`, `/clear-all`)

---

## License

Proprietary. All rights reserved.
