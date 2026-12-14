# Smart Lost & Found for Campus

**Live site:** https://smartlostfound.free.nf

A campus web app where students and staff report lost and found items, get matched automatically,
and collect items through a claim that the admin office checks and logs.

**Stack:** HTML5, CSS3, Bootstrap 5, JavaScript (fetch) · PHP 8 REST API · MySQL · Google Maps · PHPMailer (email alerts, optional and switched off)

---

## 1. Run it on your own computer (XAMPP)

1. Install **XAMPP** (https://www.apachefriends.org). Start **Apache** and **MySQL**.
2. Copy the `smart-lost-found` folder into `C:\xampp\htdocs\`.
3. Open http://localhost/phpmyadmin → **New** → database name `lostfound` → Create.
4. Click the `lostfound` database → **Import** → choose `schema.sql` → Import.
5. In the project folder, copy `config.sample.php` to **`config.php`**. For XAMPP the defaults work
   (user `root`, empty password). Set `app_url` to `http://localhost/smart-lost-found`.
6. Open http://localhost/smart-lost-found → **Log in / Register** → create an account.
7. Make yourself admin: phpMyAdmin → `lostfound` → **SQL** →
   `UPDATE users SET role = 'admin' WHERE email = 'your@email.com';`
   Then log out and log in again. The **Admin** menu appears.

## 2. Put it online for free (InfinityFree)

1. Create a free account at https://www.infinityfree.com → **Create Account** → choose a free subdomain
   (for example `smartlostfound.free.nf`).
2. In the control panel open **MySQL Databases** → create a database. Write down the
   **MySQL host name**, **database name**, **user name** and **password** shown there
   (the host is NOT `localhost` on InfinityFree).
3. Open **phpMyAdmin** for that database → **Import** → `schema.sql`.
4. Edit `config.php` on your computer:
   - `db` → the four values from step 2
   - `app_url` → `https://your-subdomain.free.nf`
   - `smtp` → see section 3 (or leave `enabled => false`)
5. Upload the files with **FileZilla** (FTP details are in the panel under **FTP Details**)
   into the **`htdocs`** folder. Upload the *contents* of `smart-lost-found/`, so `index.php` sits directly in `htdocs/`.
   You can delete InfinityFree's default `index2.html`.
6. In the panel open **SSL/TLS** (Free SSL) and install the certificate for your subdomain.
   When https works, remove the `#` from the 3 redirect lines at the bottom of `.htaccess` and upload it again.
7. Open your site, register, and make yourself admin with the SQL from step 1.7 (in the online phpMyAdmin).

**Updating the live site:** change code → test on XAMPP → push to GitHub → upload the changed files with FileZilla.

## 3. Email alerts (optional, switched off in our live site)

1. In your Google account turn on **2-Step Verification**.
2. Go to **Google Account → Security → App passwords**, create one called "Lost and Found".
3. In `config.php`: `enabled => true`, `user` and `from` = your Gmail address, `pass` = the 16-letter app password,
   `host` = `smtp.gmail.com`, `port` = `587`.
4. Post a lost item and a matching found item (same category, building, within 7 days) from two accounts:
   both addresses get an email. If email fails, the report is still saved and the match still shows on the page.

## 4. Google Maps (optional)

Without a key, item pages show a simple embedded Google map of the pickup point.
With a key (Google Cloud Console → Maps JavaScript API), paste it into `google_maps_key`
and restrict it to your website address. Change the building coordinates in `config.php` to your real campus.

## 5. Where everything is

| File | What it does | Owner |
|---|---|---|
| `index.php`, `report.php`, `item.php`, `my.php`, `admin.php`, `login.php` | Pages (Bootstrap layout) | Kashif |
| `assets/js/*.js`, `assets/css/style.css` | Browser code: forms, search, rendering, fetch calls | Kashif |
| `db.php`, `auth.php`, `api/items.php`, `api/login.php`, `api/register.php`, `lib/upload.php` | Database connection, login and roles, reports, photo upload | Asadullah |
| `schema.sql` | Tables: users, items, claims, logs | Asadullah |
| `api/match.php`, `lib/mailer.php`, map in `assets/js/item.js` | Auto-matching, PHPMailer emails, Google Maps | Santhosh |
| `api/claims.php`, `api/stats.php`, `assets/js/admin.js` | Claims, approve / reject in a transaction, dashboard | Rupanth |
| Postman tests, ER/UML diagrams, report | Testing and documentation | Challa |

## 6. API

| Method | Endpoint | Does | Errors |
|---|---|---|---|
| POST | `api/register.php` | Create account (student / staff) | 400, 409 |
| POST | `api/login.php` | Start a session | 401 |
| GET | `api/logout.php` | End the session | |
| GET | `api/items.php?q=&type=&category=&building=&from=&to=` | Search | |
| GET | `api/items.php?id=5` / `?mine=1` | One item / my items with matches | 404, 401 |
| POST | `api/items.php` | Report an item (+ photo) → returns matches | 400, 401 |
| GET | `api/claims.php` / `?scope=admin` | My claims / all claims (admin) | 401, 403 |
| POST | `api/claims.php` | Claim a found item | 400, 404, 409 |
| POST | `api/claims.php?action=approve` or `reject` | Admin decision (transaction + log) | 403, 409 |
| GET | `api/stats.php` | Dashboard numbers (admin) | 403 |

Every answer is JSON: `{ "ok": true, ... }` or `{ "ok": false, "error": "message" }`.

**Postman tip:** free hosts like InfinityFree run a browser check that blocks tools like Postman,
so run your Postman tests against XAMPP (`http://localhost/smart-lost-found/api/...`).
To stay logged in, call `api/login.php` first: Postman keeps the session cookie.

## 7. Security in short

- PDO prepared statements everywhere (no SQL injection)
- Passwords stored with `password_hash` (bcrypt), checked with `password_verify`
- Session cookie is `HttpOnly` and `SameSite=Lax`; new session id after login
- Roles checked on the server: `requireLogin()` → 401, `requireRole('admin')` → 403
- Uploads: real file type checked, max 5 MB, random file names, scripts blocked in `uploads/`
- All text is escaped before it is shown (`esc()` in JavaScript), so no XSS
- `config.php` is in `.gitignore` and blocked by `.htaccess`

## 8. Small changes you can make live

- **New category:** add `'Umbrella'` to `categories` in `config.php` → refresh.
- **Match window:** change `'match_days' => 7` in `config.php`.
- **Colours:** edit `--navy` / `--accent` in `assets/css/style.css`.
- **SQL:** `SELECT building, COUNT(*) FROM items WHERE status = 'returned' GROUP BY building;`
- **Show a 403:** log in as a student and open `api/stats.php`.
