# 🌴 GO-SRILANKA Travel Guide Website

A travel guide and trip-request website for Sri Lanka, built with plain PHP and MySQL.
Visitors find the right place for the month they travel, see it on a map, save favourites, and send a trip request in four steps. Staff answer requests from a small admin area.

![Home page](docs/screenshots/home.webp)

---

## ✨ Features

**For travellers**
- 🗓️ **Plan by season** – Every destination has its best months. The home page shows what's ideal for the month you pick, and the Destinations page filters by month, interest (beaches, heritage, hill country…) and search text.
- 🗺️ **Interactive map** – OpenStreetMap pins (Leaflet) on the Destinations page. If the map can't load, a drawn island map is shown instead.
- 🏛️ **Destination pages** – Key facts, top things to do, a 12-month season bar, a map, traveller reviews and a "Plan this trip" box.
- 🛎️ **Booking wizard** – Trip → travellers → stay & extras → review, with a live trip summary. Each request gets a reference like `GSL-00001`. No payment up front: staff confirm the price by email.
- 🧳 **My Trips** – Upcoming and past bookings with their status, cancelling a request that isn't confirmed yet, and saved destinations.
- ❤️ **Wishlist** – A heart on every destination saves it to your account.
- ⭐ **Reviews** – Travellers with a confirmed trip rate a destination from 1 to 5 stars. Ratings show on the cards.
- ✉️ **Emails** – Booking received, trip confirmed or cancelled, and an auto-reply to contact messages.

**For staff (`admin/`)**
- Confirm or cancel booking requests (the traveller gets an email).
- Read contact messages and reply by email.
- Remove reviews.
- Edit or hide destinations: text, best months, map position.

**Under the hood**
- 🔒 Prepared SQL statements, CSRF tokens on every form, password hashing, safe sessions, and escaping of everything shown on a page.
- ♿ WCAG 2.1 AA checked with axe on every page, keyboard navigation, a skip link, and support for "reduce motion".
- 🔎 Descriptions, link previews (Open Graph), structured data (schema.org), a sitemap and `robots.txt`.
- 📱 Responsive from phone to desktop. Pages work without JavaScript; scripts make them faster.

---

## 📸 Screenshots

| Destinations with map and filters | Destination page |
| --- | --- |
| ![Destinations](docs/screenshots/destinations.webp) | ![Kandy destination page](docs/screenshots/destination-detail.webp) |
| **Booking wizard (review step)** | **My Trips** |
| ![Booking wizard](docs/screenshots/booking-wizard.webp) | ![My Trips](docs/screenshots/my-trips.webp) |
| **Admin: booking requests** | **On a phone** |
| ![Admin bookings](docs/screenshots/admin-bookings.webp) | <img src="docs/screenshots/mobile-home.webp" alt="Home page on a phone" width="45%"> <img src="docs/screenshots/mobile-menu.webp" alt="Menu on a phone" width="45%"> |

---

## 🛠️ Built With

- **PHP 8.1+** (no framework) with **mysqli**
- **MySQL / MariaDB**
- **HTML, CSS and plain JavaScript** (no build step)
- [**Leaflet**](https://leafletjs.com/) + **OpenStreetMap** for the map
- [**PHPMailer**](https://github.com/PHPMailer/PHPMailer) for sending email (installed with Composer)

---

## 🚀 Getting Started

### ✅ Prerequisites
- [XAMPP](https://www.apachefriends.org/) (or any Apache + MySQL/MariaDB + PHP 8.1+ setup)
- [Composer](https://getcomposer.org/), only if you want to send real emails

### 🔧 Installation

1. Clone the repository into `C:\xampp\htdocs\`:
   ```bash
   git clone https://github.com/MatheeshaKoralegedara/GO-SRILANKA-Travel-Guide-Web-Site.git
   ```
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Create the database. In phpMyAdmin → **Import**, import `database/schema.sql`, then `database/seed.sql` (the destination content).
4. Copy `config.example.php` to `config.php` and set your database user and password. `config.php` is never committed.
5. Open <http://localhost/GO-SRILANKA-Travel-Guide-Web-Site/start.php>.

### 🛠️ Admin access

Create an account on the site, then make it an admin:

```bash
C:\xampp\php\php.exe tools\make-admin.php your-username
```

Sign out and back in. An **Admin** link appears in the menu, or open `admin/` directly.
To take the access away, run the same command with `--remove` at the end.

### ✉️ Email

By default (`'driver' => 'log'` in `config.php`), emails are **not sent**. Each one is saved as an `.eml` file in `storage/mail/`; double-click it to open it in Outlook or Thunderbird. This is handy while developing.

To send real emails:
1. Run `composer install` in the project folder (installs PHPMailer into `vendor/`).
2. In `config.php`, set `'driver' => 'smtp'` and fill in the `smtp` settings. For Gmail, use an [App Password](https://support.google.com/accounts/answer/185833).
3. Set `staff_email` to the inbox that should receive new bookings and contact messages.

If sending fails, the booking or message is still saved. The error goes to the PHP error log.

### ♻️ Updating an older copy of the database

Import the files in `database/migrations/` that you haven't run yet, in order, then `database/seed.sql`:
`001_link_bookings_to_users.sql` → `002_ui_v2.sql` → `003_accounts_reviews_admin.sql`.

- Re-importing `schema.sql` is safe: it only creates missing tables.
- Re-importing `seed.sql` resets the destination content, including admin edits. Wishlists and reviews are kept.

### 🌍 Going live

**Step-by-step guide for a free demo on InfinityFree: [docs/DEPLOY.md](docs/DEPLOY.md).**

- `tools/build-live.php` builds an upload package in `build/` (not committed): the site files with a live `config.php`, the 404 path fixed for the domain root, and `live-database.sql` ready for phpMyAdmin.
- `'demo_mode' => true` in `config.php` shows "Portfolio demo" notices; the `contact` settings replace the phone, email and address shown on the site; `'mail' => ['driver' => 'off']` sends nothing; `'debug' => false` hides PHP errors from visitors.
- `index.php` sends visitors from the site's root to `start.php`.
- Use HTTPS. The session cookie is then sent over HTTPS only.
- Set `site_url` in `config.php` so links in emails and link previews use your real address.
- In `.htaccess`, change the `ErrorDocument` path if the site isn't in a folder called `GO-SRILANKA-Travel-Guide-Web-Site`.
- Add your sitemap's full address (`…/sitemap.php`) to `robots.txt` and to Google Search Console.

---

## 📁 Project Structure

```
├── start.php, destination.php, booknow.php, contact.php, login.php, my-trips.php, view.php
│                         pages (process_*.php, *_toggle.php, *_submit.php handle forms)
├── admin/                staff area: bookings, messages, reviews, destinations
├── templates/            page templates and shared parts (destination card, heart button…)
├── includes/             shared PHP: security, config, destinations, reviews, wishlist, email
│   └── layout/           header, navigation, footer (site and admin)
├── assets/css, js, img/  styles, scripts, WebP images
├── database/             schema.sql, seed.sql, migrations/
├── tools/                command-line helpers (make-admin.php, optimize-image.php, build-live.php)
├── storage/mail/         emails saved by the 'log' mail driver (not committed)
└── docs/screenshots/     README images
```

Folders that only hold code (`includes/`, `templates/`, `database/`, `tools/`, `storage/`, `vendor/`) are blocked from direct web access with `.htaccess`.
