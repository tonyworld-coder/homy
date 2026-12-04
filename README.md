# Homy

Property marketplace for Nigeria: landlords publish homes for rent or sale, tenants inspect them, and payments run through **Paystack**. Built as a **PHP and MySQL** application with a dashboard for landlords, tenants, and admins.

This repository is prepared for **portfolio and HR review**. Live keys, the database password, listing photos, and ownership documents are **not** included.

---

## Highlights (portfolio)

- **Accounts** — Registration as tenant or landlord, email verification, password reset, remember-me, role-based dashboard access, and session timeout.
- **Listings** — Landlords add a property with photos, amenities, and proof of ownership. Public pages show only admin-approved listings. Search, filters, sort, and pagination are live.
- **Ownership review** — Proof documents are private. An admin approves or rejects them before a listing goes public.
- **Service fee** — Tenants see the landlord’s price plus a fixed fee that depends on the price band. Landlords still see the price they entered.
- **Deals** — A tenant pays the service fee to reveal the landlord’s contact, inspects the property, then approves or declines. After approval, the property price is paid and Paystack transfers it to the landlord’s saved bank account. The service fee stays with Homy. A decline happens before that payment, so the property price is not refunded.
- **Admin** — Review listings, restore soft-deleted users, and retry a landlord payout from the Deals page.

## Tech stack

| Layer | Technology |
|--------|------------|
| App | PHP, server-rendered pages, JSON controllers |
| Database | MySQL |
| Frontend | Bootstrap, jQuery, the Homy HTML template |
| Payments | Paystack (checkout and transfers) |
| Local dev | Laragon on Windows |

## Repository layout

```
homy/
├── index.php, listing.php, listing_details.php   # Public site
├── dashboard/          # Landlord, tenant, and admin pages
├── controller/         # Auth, listings, payments, admin actions
├── config/             # Example database, app, and Paystack settings
├── database/schema.sql # Empty schema for a new database
├── css/, js/, images/  # Front-end assets
└── uploads/, documents/  # Created at runtime; not committed
```

---

## Quick start (local)

**Prerequisites:** PHP 8+, MySQL (for example [Laragon](https://laragon.org/) on Windows).

```powershell
# From the repo folder
copy config\database.example.php config\database.php
copy config\paystack.example.php config\paystack.php
# Edit database.php with your MySQL user, password, and database name.
# Import the schema, then open the site.
```

Import `database/schema.sql` into a database named `homy` (or the name you set in `config/database.php`).

With Laragon, put the project in `www/homy` and open `http://localhost/homy`.

Create the first admin directly in `users` (`role` = `admin`) after you register, or update that row in MySQL. There is no seeded admin password in this repo.

To take real payments, paste your Paystack test keys into `config/paystack.php`. Landlords save a bank account under **Account Settings** before a property payout can be sent.

---

## Deploying later

1. Upload the code. Do not upload `config/database.php` or `config/paystack.php` from your PC if they contain local secrets. Create those two files on the server from the `.example` copies.
2. Import `database/schema.sql`.
3. Set `base_url` in `config/app.php` to the live address, for example `https://yourdomain.com`.
4. If the host does not deliver PHP `mail()`, fill the SMTP fields in `config/app.php`. Verification and password-reset emails use that configuration.
5. In the Paystack dashboard, point the callback at the live site and enable transfers. The platform balance must be able to cover landlord payouts.

---

## Security and configuration

- `config/database.php` and `config/paystack.php` are gitignored. Commit only the `.example` files.
- `uploads/` and `documents/` are gitignored. Ownership files are blocked from direct web access by `documents/.htaccess` and are served through a logged-in controller.
- Never commit payment keys, database passwords, or user documents.

---

## License

Proprietary / all rights reserved unless a `LICENSE` file is added. Suitable for **portfolio and HR review**; contact the author for reuse.
