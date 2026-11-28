<div align="center">

<img src="docs/screenshots/banner.png" alt="Laravel Backend Starter" width="100%">

### An admin dashboard and REST API for a UI-kit store, on Laravel 13

Authentication, sessions and role-based access with Jetstream; products, categories, galleries and subscriptions<br>
managed from the dashboard; a Sanctum API for the mobile or web client; and Midtrans for payments.

![Laravel](https://img.shields.io/badge/Laravel_13-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP_8.3+-777BB4?style=flat-square&logo=php&logoColor=white)
![Jetstream](https://img.shields.io/badge/Jetstream_5-6366F1?style=flat-square)
![Livewire](https://img.shields.io/badge/Livewire-FB70A9?style=flat-square&logo=livewire&logoColor=white)
![Sanctum](https://img.shields.io/badge/Sanctum-API_tokens-FF2D20?style=flat-square)
![Tailwind](https://img.shields.io/badge/Tailwind_CSS_4-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white)
![Vite](https://img.shields.io/badge/Vite-646CFF?style=flat-square&logo=vite&logoColor=white)
![Midtrans](https://img.shields.io/badge/payments-Midtrans-002855?style=flat-square)

</div>

---

## 📸 Screenshots

<img src="docs/screenshots/auth.png" alt="Login and dashboard" width="100%">

<img src="docs/screenshots/products.png" alt="Products table and create form" width="100%">

<img src="docs/screenshots/catalog.png" alt="Categories and subscriptions" width="100%">

<sub>Screenshots use demo data.</sub>

## ✨ Features

**Dashboard (web, Jetstream + Livewire)**

- 🔐 Login, registration, password reset, profile and password updates, two-factor authentication, browser sessions and account deletion, all from Jetstream and Fortify.
- 👮 An `admin` middleware: only users with the `ADMIN` role can manage the catalog. `roles` is not mass-assignable, so users cannot promote themselves.
- 📦 **Products** with category, subtitle, description, features, Figma/Sketch flags, thumbnail and a source file.
- 🖼️ **Galleries** per product (shallow nested resource: `product/{product}/gallery`).
- 🏷️ **Categories** with thumbnails.
- 💳 **Subscriptions**: view, edit status and inspect every Midtrans transaction.
- ⚡ Every table is an AJAX DataTable served by Yajra DataTables.

**REST API (Sanctum)**

- Public product and category listings, register and login (rate limited), profile, logout and checkout.
- Checkout creates a subscription with a server-side price and returns a **Midtrans Snap** payment URL (GoPay and bank transfer).
- The Midtrans callback verifies the signature and re-fetches the status from Midtrans before updating the subscription.

## 🧭 Architecture

```mermaid
flowchart LR
    subgraph Clients
      A([Admin<br/>browser])
      M([Mobile / web<br/>client])
    end
    A -->|session| W["Web routes<br/>Jetstream · Livewire · DataTables"]
    M -->|Bearer token| API["API routes<br/>Sanctum · throttle"]
    W --> L["Laravel 13"]
    API --> L
    L --> DB[("Database")]
    L --> S[("public disk<br/>uploads")]
    API -->|"checkout"| MT["Midtrans Snap"]
    MT -->|"callback (signed)"| API
```

## 📡 API

| Method | Endpoint | Auth |
| --- | --- | --- |
| `GET` | `/api/products` | – |
| `GET` | `/api/categories` | – |
| `POST` | `/api/register` | – (5/min) |
| `POST` | `/api/login` | – (5/min) |
| `GET` | `/api/user` | Sanctum |
| `POST` | `/api/user` | Sanctum |
| `POST` | `/api/logout` | Sanctum |
| `POST` | `/api/checkout` | Sanctum |
| `POST` | `/api/midtrans/callback` | Midtrans signature |

<details>
<summary><b>Example: log in and check out</b></summary>

```bash
# 1. log in and keep the token
curl -X POST http://localhost:8000/api/login \
     -H "Accept: application/json" \
     -d email=user@example.com -d password=secret

# 2. start a subscription checkout
curl -X POST http://localhost:8000/api/checkout \
     -H "Accept: application/json" \
     -H "Authorization: Bearer <token>"
# => { "meta": { ..., "message": "Transaksi berhasil" },
#      "data": { "payment_status": "PENDING", "payment_url": "https://app.sandbox.midtrans.com/snap/..." } }
```

</details>

## 🚀 Getting started

Requirements: PHP 8.3+, Composer 2, Node.js 20+.

```sh
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm install && npm run build
php artisan serve
```

Set `ADMIN_EMAIL` and `ADMIN_PASSWORD` in `.env` before seeding; otherwise a random admin password is printed once.

### Environment

| Variable | Purpose |
| --- | --- |
| `ADMIN_EMAIL`, `ADMIN_PASSWORD` | First admin account created by the seeder |
| `MIDTRANS_SERVER_KEY`, `MIDTRANS_CLIENT_KEY` | Midtrans credentials |
| `MIDTRANS_IS_PRODUCTION`, `MIDTRANS_IS_SANITIZED`, `MIDTRANS_IS_3DS` | Midtrans options |
| `SUBSCRIPTION_PRICE` | Subscription price, decided on the server (default `50000`) |

## 🔒 Security notes

- Subscription price and status are decided server-side (`SUBSCRIPTION_PRICE`), never by the client.
- Midtrans callbacks are rejected unless the `signature_key` matches, and the status is re-fetched from Midtrans. If `MIDTRANS_SERVER_KEY` is empty, every callback is rejected (fail closed).
- Login and register are rate limited (5/min per email + IP); the API is limited to 60/min.
- API tokens expire after `SANCTUM_EXPIRATION` minutes (default 7 days), and `sanctum:prune-expired` runs daily through the scheduler (`php artisan schedule:work` locally, or a cron entry for `schedule:run`).
- `roles` is not mass assignable, so register and profile updates cannot grant `ADMIN`.
- Uploads accept only jpg, png or webp images up to 2 MB and are stored on the `public` disk.
- `tests/Feature/ApiSecurityTest.php` covers the callback signature, role escalation, token expiry and admin-only routes. CI runs the suite plus `composer audit` and `npm audit`.

## 📁 Project structure

```
app/Http/Controllers        dashboard controllers (Product, Category, Gallery, Subscription)
app/Http/Controllers/API    API controllers (User, Product, Category, Subscription, Midtrans)
app/Http/Middleware         IsAdmin
app/Http/Requests           form validation (Product, Category, Gallery)
app/Support/Midtrans.php    Midtrans configuration
resources/views/pages       dashboard pages
routes/web.php, api.php     routes
```
