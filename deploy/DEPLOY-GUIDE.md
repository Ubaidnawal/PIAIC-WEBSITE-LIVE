# Deploy Guide — pvafast.online (Hostinger Single Web Hosting)

This bundle (`public_html/`) is a ready-to-upload copy of the PHP project.
The whole folder goes into your Hostinger **public_html** directory.

```
public_html/
├── index.php          ← 301-redirects the domain root → /Website/
├── Website/           ← public site (index, gmail, facebook, …)
├── admin/             ← admin panel
├── includes/          ← shared code + db_connect.php (DB credentials live here)
├── ajax/              ← cart endpoints
├── Image/             ← product images
├── assets/            ← shared frontend assets
├── cache/             ← writable cache dir (PHP writes here)
└── database.sql       ← schema + default admin user
```

---

## Step 1 — Upload the files

1. Log into **hPanel** (hpanel.hostinger.com).
2. Open **Files → File Manager**, navigate to `public_html`.
3. Select all **contents** of this bundle's `public_html/` folder and upload
   (or open the whole folder in an FTP client — credentials under
   **Files → FTP Accounts**).
4. (Optional) Clear the sample `index.html` Hostinger places in `public_html`
   if it's there — it can shadow your redirect.

## Step 2 — Create the MySQL database

1. In hPanel go to **Databases → MySQL Databases**.
2. Click **Create New Database**:
   - Name: `gmail_website`  →  Hostinger will store it as `u<username>_gmail_website`
   - **Create a user for this database** and set a strong password
   - Write down the **full DB name**, **username**, and **password**.
3. Open **phpMyAdmin** (button on the same page), select your new database,
   then **Import → Choose File →** upload `database.sql` → **Go**.
   - This creates all tables and the default admin (`admin` / `admin123`).

## Step 3 — Point the app at the database

1. Open `public_html/includes/db_connect.php` in File Manager's editor.
2. Replace the `$dbname`, `$username`, `$password` values with the ones from
   Step 2 (keep `$host = 'localhost'`).
3. Save. A filled-in template is also in this bundle as
   `db_connect.production.php` — you can copy it over and edit.
4. (Optional but safe) do the same for `public_html/Website/db_connect.php`.

## Step 4 — Connect the domain

1. In hPanel go to **Domains**, click on `pvafast.online`.
2. Under **Assign to website / hosting**, attach it to your **Single Web Hosting**
   plan. Hostinger will auto-configure the nameservers and HTTPS.
3. Wait 15–60 min for DNS to propagate, then visit:
   - `https://pvafast.online` → redirects to `/Website/`
   - `https://pvafast.online/admin` → admin login (`admin` / `admin123`)

## Step 5 — Verify & finish

- **Cache:** make sure `public_html/cache/` is writable (it normally is on
  Hostinger). If you ever see permission errors, chmod it to `755`.
- **Gmail App Password:** the contact forms use SMTP.
  Edit `public_html/includes/config.php` and paste a 16-char Gmail **App Password**
  (Google Account → Security → 2-Step Verification → App passwords).
- **Admin password:** change the default `admin123` after first login.

---

## Notes

- All SEO/sitemap URLs auto-detect the domain (`seo.php` `pva_base_url()`),
  so no code changes are needed for the live URL.
- `package.json` / `sharp` are local-only build tooling — they are **not**
  part of the site and don't need to be on the server.
- Re-deploying later = re-upload the changed files; keep `database.sql` imports
  for schema changes only (importing it again would reset tables).
