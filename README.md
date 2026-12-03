# Pustak Sansar (पुस्तक संसार) — Nepali Books • Better Tomorrows

Bilingual (Nepali primary, English secondary) Nepali book publishing house and online bookstore built with **Laravel 11**, **Blade**, **Tailwind CSS 3**, **Alpine.js**, and **Spatie Laravel Permission**.

## Features
- **Bilingual Storefront (`ne` / `en`)** with Nepali (`०-९`) / English (`0-9`) numeral toggle, Mukta / Noto Sans Devanagari + Playfair Display + Inter typography, and Bikram Sambat (`BS`) date conversion (`BikramSambatService` + Carbon macros).
- **Book Catalog & Discovery**: 54 seeded Nepali books across 11 bilingual categories, 15 authors, 5 publishers, series, translators, live search suggestions (title, author, ISBN, Devanagari), faceted filters, PDF sample reader modal, and JSON-LD (`Book`, `Product`, `Offer`, `Person`) + XML Sitemap (`/sitemap.xml`).
- **Nepal-Focused Checkout & Payments**:
  - Cash on Delivery (COD)
  - eSewa v2 (HMAC-SHA256 signature + sandbox simulator)
  - Khalti ePayment v2 (initiate & lookup + sandbox simulator)
  - Bank Transfer / Fonepay QR with receipt upload & manual verification
  - District-based Nepal shipping zones (`Kathmandu Valley`, `Outside Valley`), coupon codes (`NAMASTE10`, `PUSTAK200`), pre-orders, and DomPDF printable invoices & shipping labels.
- **Customer Dashboard**: Orders, wishlist, saved Nepal addresses, and signed expiring e-book download URLs.
- **Manuscript Submissions & Editorial Queue**: Multi-step manuscript submission form (PDF/DOCX), author tracking code, and editor review workflow (`Received → Under Review → Revision Requested / Accepted / Rejected`) with notes & notification hooks.
- **Literary Blog & Events**: Bilingual journal articles and book launches/signings with RSVP.
- **Role-Protected Admin Panel (`/admin`)**: Dashboard analytics & low-stock alerts, Books CRUD + WebP/blur-up optimization + CSV export/import, Orders & Invoices, Manuscripts, Blog, Events, CMS Pages/Banners/Testimonials, Coupons/Shipping, Users/Roles, Settings & Activity Log.

---

## Setup Instructions

```bash
# 1. Install PHP & Node dependencies
composer install
npm install

# 2. Configure environment
cp .env.example .env
php artisan key:generate
```

Update `.env` with your MySQL credentials (or keep `DB_CONNECTION=sqlite` for local development without MySQL):
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pustak_sansar
DB_USERNAME=root
DB_PASSWORD=
```

Ensure PHP's `gd` extension is enabled in `php.ini` (`extension=gd`) for Intervention Image WebP cover optimization.

```bash
# 3. Link storage, migrate & seed sample data (54 books, 15 authors, 11 categories, orders, blog, events)
php artisan storage:link
php artisan migrate:fresh --seed

# 4. Build frontend assets (or run Vite dev server)
npm run build
# or: npm run dev

# 5. Start Laravel server & queue worker
php artisan serve
php artisan queue:work
```

---

## Payment Sandbox Setup

By default, `PAYMENT_SANDBOX_SIMULATE=true` is enabled in `.env` so eSewa and Khalti can be tested locally via built-in sandbox confirmation screens without external network dependency.

To connect directly to **live eSewa RC / Khalti Sandbox APIs**:
```env
PAYMENT_SANDBOX_SIMULATE=false

# eSewa v2 Sandbox
ESEWA_MERCHANT_CODE=EPAYTEST
ESEWA_SECRET_KEY="8gBm/:&EnhH.1/q"
ESEWA_BASE_URL=https://rc-epay.esewa.com.np
ESEWA_STATUS_URL=https://rc.esewa.com.np/api/epay/transaction/status/

# Khalti v2 Sandbox
KHALTI_BASE_URL=https://a.khalti.com/api/v2
KHALTI_SECRET_KEY=your_khalti_test_secret_key
KHALTI_PUBLIC_KEY=your_khalti_test_public_key
```

---

## Default Credentials (Seeded)

| Role | Email | Password |
| :--- | :--- | :--- |
| **Admin** | `admin@pustaksansar.com.np` | `Password@123` |
| **Editor** | `editor@pustaksansar.com.np` | `Password@123` |
| **Customer** | `reader@pustaksansar.com.np` | `Password@123` |

- Sample Coupon Codes: `NAMASTE10` (10% off), `PUSTAK200` (NPR 200 off orders ≥ NPR 1,000)
- Sample Manuscript Tracking Code: `MS-2026-1001`

---

## Running Tests

```bash
php artisan test
```
