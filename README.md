# Top Gear Performance — Website

Marketing website and admin dashboard for **Top Gear Performance Pvt Ltd**
(93A Bois Place, Boralesgamuwa, Sri Lanka). Plain PHP 8 (no framework),
Bootstrap 5 grid, custom CSS/JS. Services, work and stats are managed from the
admin dashboard and stored in MySQL; the public site falls back to built-in
content when the database is unavailable.

## Repository layout

On the server these three folders are siblings in the account home directory.
`topgear-private/` must sit **outside** the web root.

```
public_html/                    Public website (document root of the main domain)
  assets/                       CSS, JS, fonts, images, vendor libs
  includes/                     Shared init.php, header.php, footer.php
  uploads/                      Runtime uploads (enquiry + work photos)
  *.php                         Pages (index, about, services, work, motorsport, contact …)

topgear-private/                Shared code + config, NOT web-accessible
  bootstrap.php                 Config loader + PDO connection + helpers
  config.sample.php             Template — copy to config.php and fill in
  content.php                   Content model (DB-backed, with fallbacks)
  images.php                    Image/upload handling

admin.topgearperformance.lk/    Admin dashboard (document root of the admin subdomain)
  install.php                   One-time setup: creates tables, seeds content, first admin
  login.php / logout.php        Auth
  services.php / work.php / stats.php / enquiries.php / account.php
```

## Requirements

- PHP 8.x with `pdo_mysql`
- MySQL / MariaDB

## Setup

1. Place the three folders so `topgear-private/` is a sibling of `public_html/`
   (one level above the web root).
2. Create a MySQL database and user.
3. Copy `topgear-private/config.sample.php` to `topgear-private/config.php` and
   fill in the database credentials, URLs and `site_root`.
4. Open `https://<admin-subdomain>/install.php` once to create the tables, seed
   the current content, and set the first admin username/password.
5. Ensure `public_html/uploads/` and its subfolders are writable (755/775).

## Notes

- **`topgear-private/config.php` is never committed** — it holds the database
  password. Only `config.sample.php` is in the repo.
- Admin credentials live in the `admins` table (password stored as a bcrypt hash).
- `source-photos/` (raw originals) is intentionally excluded from the repo.
