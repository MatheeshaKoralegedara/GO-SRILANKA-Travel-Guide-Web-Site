# 🌴 GO-SRILANKA Travel Guide Website

A simple and interactive travel guide website showcasing the beauty of Sri Lanka.  
This project highlights top tourist destinations across the island with dedicated pages, images, and descriptions.  
It also includes booking and contact functionality powered by PHP.

---

## 📌 Overview

Sri Lanka is one of the most attractive travel destinations in South Asia, filled with rich culture, history, and natural beauty.  
**GO-SRILANKA Travel Guide Website** provides an easy way for visitors to explore destinations like Kandy, Galle, Hambantota, Kurunegala, Trincomalee, Bundala, and more.  

The site includes:
- Separate destination pages (`kandy.html`, `galle.html`, etc.)
- Image galleries for each location
- A **booking page** to reserve tours
- A **contact form** with PHP backend
- **User authentication** support (register, login, logout)

---

## ✨ Features

- 🗺️ **Destinations** – Six destinations from the database with search, interest and travel-month filters, an island map, and a detail page for each (things to do, a 12-month season bar, map and a "Plan this trip" box).
- 📷 **Photo Galleries** – Visual highlights of each location.
- 📩 **Contact Form** – Visitors can reach out via `contact.php`.
- 🛎️ **Booking Wizard** – `booknow.php` plans a trip in 4 steps (trip, travellers, stay & extras, review) with a live trip summary; it still works without JavaScript. Each request gets a reference like GSL-00001 and a status.
- 🔐 **Sign in** – One page (`login.php`) to sign in or create an account; it returns you to the page you were on.
- 🧳 **My Trips** – `my-trips.php` lists your upcoming and past bookings with their status, lets you cancel a request that isn’t confirmed yet, and shows your saved destinations.
- ❤️ **Wishlist** – A heart on every destination saves it to your account.
- ⭐ **Reviews** – Travellers with a confirmed trip can rate a destination (1–5 stars) and write a review; ratings show on the cards.
- 🗺️ **Interactive Map** – OpenStreetMap pins (Leaflet) on the Destinations page; a drawn island map is shown if it can’t load.
- 🛠️ **Admin Area** – `admin/` for staff: confirm or cancel bookings, read contact messages, remove reviews, and edit or hide destinations.
- 📱 **Responsive Design** (works on desktop & mobile).

---

## 🛠️ Built With

- **HTML5** – Structure of web pages
- **CSS3** – Styling and layout
- **JavaScript** – Basic interactivity
- **PHP** – Backend logic (forms, login, DB connection)
- **MySQL** – Database support (`db_connect.php`)

---

## 🚀 Getting Started

Follow these steps to run the project locally.

### ✅ Prerequisites
- [XAMPP](https://www.apachefriends.org/) / [WAMP](https://www.wampserver.com/) / Local Apache+MySQL+PHP setup
- PHP 7.0+
- MySQL database

### 🔧 Installation

1. Clone this repository:
   ```bash
   git clone https://github.com/MatheeshaKoralegedara/GO-SRILANKA-Travel-Guide-Web-Site.git
   ```
2. Copy the project folder into `C:\xampp\htdocs\` (or your web server's root) and start **Apache** and **MySQL** in XAMPP.
3. Create the database: open phpMyAdmin → **Import** → choose `database/schema.sql`, then import `database/seed.sql` (the destination content).
   - Already have an older `gsl_database`? Import the files in `database/migrations/` you have not run yet, in order (`001_link_bookings_to_users.sql`, `002_ui_v2.sql`, then `003_accounts_reviews_admin.sql`), before `seed.sql`.
   - Re-importing `schema.sql` is safe: it only creates tables that are missing. Re-importing `seed.sql` resets the destination content, including changes made in the admin area (wishlists and reviews are kept).
4. Copy `config.example.php` to `config.php` and set your database user and password. (`config.php` is not committed.)
5. Open `http://localhost/GO-SRILANKA-Travel-Guide-Web-Site/start.php`.
6. (Optional) Give your account access to the admin area: register on the site, then run `C:\xampp\php\php.exe tools\make-admin.php your-username` and open `admin/`.

---

## 📸 Screenshots

### 🏠 Home Page
<img width="1920" height="1080" alt="Screenshot (863)" src="https://github.com/user-attachments/assets/2cccec69-c41b-474d-aae4-905c36bcbca6" />

### 🔐 Registration Page
<img width="1920" height="1080" alt="Screenshot (864)" src="https://github.com/user-attachments/assets/aa1d0cb0-b0c9-448a-a8ab-bff1db8f0269" />

### 🔐 Login Page
<img width="1920" height="1080" alt="Screenshot (865)" src="https://github.com/user-attachments/assets/a2abc76d-336a-4e83-a6d5-77c13b09663b" />

### 🗺️ Destinations Page
<img width="1920" height="1080" alt="Screenshot (867)" src="https://github.com/user-attachments/assets/f42a05c7-22ed-455c-90d7-6e11ef642642" />

### 🗺️ Destinations Page
<img width="1920" height="1080" alt="Screenshot (868)" src="https://github.com/user-attachments/assets/e06d4c61-eb0b-4590-b5eb-7a5176fa3913" />

### 📞 Book Now Page
<img width="1920" height="1080" alt="Screenshot (869)" src="https://github.com/user-attachments/assets/b1232271-baab-483d-8240-c2c986e5a7bf" />



