# 🌍 Putting the demo online (InfinityFree)

This guide puts GO SRILANKA online as a **portfolio demo** on [InfinityFree](https://www.infinityfree.com), a free PHP + MySQL host.
It takes about 30 minutes. A new free address can take a few hours to start working.

On the demo site:

- Every page shows a "Portfolio demo" notice, and the booking and contact forms ask visitors to use made-up details.
- The real phone number and email are replaced with placeholders (`demo@example.com`).
- No emails are sent, and none are saved (mail driver `off`).
- PHP errors are logged but not shown to visitors (`debug => false`).

> Menu names on InfinityFree change from time to time. If a button below has a slightly different name, look for the closest match.

---

## 1. Create the hosting account

1. Sign up at **infinityfree.com** and confirm your email.
2. In the client area, click **Create Account**.
3. Choose a **free subdomain**, for example `gosrilanka.infinityfreeapp.com` (the endings on offer vary).
4. Finish the steps. Write down the **account username** (`if0_…`) and open **Account details** to see the **account password**. You need both later.

## 2. Create the database

1. Open the account's **Control Panel** and go to **MySQL Databases**.
2. Create a database, for example `gosrilanka`. Its full name becomes `if0_12345678_gosrilanka`.
3. Note the four values the panel shows:

   | Setting       | Looks like                     |
   |---------------|--------------------------------|
   | MySQL host    | `sql123.infinityfree.com`      |
   | MySQL user    | `if0_12345678`                 |
   | Password      | your hosting account password  |
   | Database name | `if0_12345678_gosrilanka`      |

## 3. Build the upload package (on your PC)

1. In the project folder, run:

   ```
   C:\xampp\php\php.exe tools\build-live.php
   ```

   The first time, it creates **`build/config.live.php`** and stops.
2. Open `build/config.live.php` and fill in the four database values from step 2.
   You can also set `site_url` to your address, e.g. `'https://gosrilanka.infinityfreeapp.com'` (no slash at the end).
3. Run the same command again. When it says **Ready to upload**, the `build/` folder holds:

   | File / folder               | What it is                                                         |
   |-----------------------------|--------------------------------------------------------------------|
   | `build/live/`               | the website files to upload, already including `config.php`        |
   | `build/live-database.sql`   | tables and sample destinations, for phpMyAdmin                     |
   | `build/gosrilanka-live.zip` | the same files as `build/live/`, zipped                            |

The package leaves out what the live site doesn't need (`docs/`, `tools/`, `database/`, README…) and points the 404 page at `/404.php`.

> `build/` holds your database password. It is in `.gitignore`: never commit it or share it.

## 4. Upload the files

The files go **inside `htdocs`**, not in a folder of their own: `htdocs/start.php`, `htdocs/assets/…` and so on.

**Option A: FileZilla (recommended, keeps the folders as they are)**

1. Install [FileZilla](https://filezilla-project.org).
2. Connect with the FTP details from the client area (**Account details → FTP details**): host `ftpupload.net`, your `if0_…` username, your account password, port `21`.
3. On the right, open `htdocs` and delete the host's default page (e.g. `index2.html`) if there is one.
4. On the left, open `build/live/`, select **everything inside it**, and drag it into `htdocs`.

**Option B: the online File Manager**

1. Open **File Manager** from the client area and go into `htdocs`.
2. Upload the files and folders from `build/live/`, keeping the same folder structure. Check that `.htaccess` was uploaded too (it starts with a dot, so it can be hidden).

## 5. Import the database

1. In the Control Panel, open **MySQL Databases** and click **phpMyAdmin** next to your database.
2. Make sure your database is selected on the left (`if0_…_gosrilanka`).
3. Open the **Import** tab, choose `build/live-database.sql`, and click **Import** (or **Go**).
4. You should now see tables such as `users`, `destinations` and `bookings`.

> Import `live-database.sql`, not the files in `database/`: those try to create a database of their own, which InfinityFree doesn't allow.

## 6. Open the site and make yourself admin

1. Visit your address. You should be sent to the home page with the orange "Portfolio demo" bar.
2. Click **Sign in → Create an account** and register your own user.
3. In phpMyAdmin, open the **SQL** tab and run (with your username):

   ```sql
   UPDATE users SET role = 'admin' WHERE username = 'your-username';
   ```

4. Sign out and in again. **Admin** now appears in the menu (the staff area is at `/admin/`).

## 7. Turn on HTTPS

1. In the client area, open **Free SSL Certificates** and request one for your domain. Follow the steps it shows (they add a DNS record for you on free subdomains).
2. Once it's active, open the site with `https://`.
3. Set `site_url` in `htdocs/config.php` (or in `build/config.live.php` and upload again) to the `https://` address.

## 8. Check that everything works

- [ ] The home page, Destinations, a destination page, Plan a trip and Contact all open.
- [ ] A made-up address like `/nothing-here` shows the site's own "page not found" page.
- [ ] Registering, signing in, booking a trip, wishlist hearts and My Trips all work.
- [ ] The contact form says the message was sent, and it appears in **Admin → Messages**.
- [ ] `/includes/config.php`, `/database/` and `/config.php` do **not** show any code or settings.
- [ ] The footer shows the demo text and the link to GitHub, and no real phone number.

Optional: add `Sitemap: https://your-address/sitemap.php` to `robots.txt` and submit it in Google Search Console.

---

## Troubleshooting

| You see                                             | Try this                                                                                                                                     |
|-----------------------------------------------------|----------------------------------------------------------------------------------------------------------------------------------------------|
| "Error 500" on every page                           | Delete the `Options -Indexes` line at the top of `htdocs/.htaccess`; a few hosts don't allow it.                                              |
| "Sorry, something went wrong on our side"          | Usually the database settings. Check the four database values in `htdocs/config.php`. The host is `sqlNNN.infinityfree.com`, **not** `localhost`.                         |
| Pages work but there are no destinations            | The database import didn't run, or ran into a different database. Repeat step 5.                                                             |
| The domain doesn't open yet                         | New free subdomains can take up to 72 hours to work everywhere. Try another network or wait.                                                 |
| Changes you uploaded don't show                     | Clear the browser cache (Ctrl+F5). CSS and JS are cached for a while.                                                                        |
| You want to see the PHP error                       | Set `'debug' => true` in `htdocs/config.php` for a moment, reload, then set it back to `false`.                                              |

## Updating the live site later

1. Make your changes and commit them as usual.
2. Run `C:\xampp\php\php.exe tools\build-live.php` again (your `build/config.live.php` is kept).
3. Upload the changed files from `build/live/` to `htdocs`, overwriting the old ones.
4. If a change needs a database update, open the matching file from `database/migrations/`, copy everything **except** the `USE gsl_database;` line, and run it in phpMyAdmin's **SQL** tab with your database selected.
