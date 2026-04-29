# Deployment Guide — The Laser Room Stratford

**Site:** thelaserroomstratford.co.uk
**Host:** Fasthosts Linux Apache
**Method:** FTP upload

---

## Pre-Deployment Checklist

Before you touch an FTP client, confirm the following:

- [ ] SSL certificate is active in your Fasthosts control panel (go to Hosting → SSL/TLS and check the status shows Active)
- [ ] You have your FTP credentials ready — host, username, and password from the Fasthosts dashboard (see step 1 below)
- [ ] You have FileZilla installed — it is free and works on Windows, Mac, and Linux. Download from: https://filezilla-project.org

---

## Step 1 — Get Your FTP Credentials from Fasthosts

1. Log in to your Fasthosts control panel at https://www.fasthosts.co.uk
2. Go to **Hosting** in the top navigation
3. Select your hosting package (thelaserroomstratford.co.uk)
4. Look for **FTP** or **File Manager** in the menu
5. Your FTP details will be shown here:
   - **Host:** usually `ftp.thelaserroomstratford.co.uk` or a Fasthosts FTP server address
   - **Username:** your FTP username (often your Fasthosts username or a specific FTP account)
   - **Password:** your FTP password
   - **Port:** 21 (standard FTP)
6. Note these down — you will need them in FileZilla

---

## Step 2 — Connect to Your Server in FileZilla

1. Open FileZilla
2. At the top of the screen, fill in the **Quickconnect bar**:
   - **Host:** your FTP host address from step 1
   - **Username:** your FTP username
   - **Password:** your FTP password
   - **Port:** 21
3. Click **Quickconnect**
4. If prompted about an unknown certificate, click **OK** / **Trust**
5. You will see two panels — **left is your computer**, **right is the server**

---

## Step 3 — Navigate to the Right Folder on the Server

On the right-hand panel (the server), look for the web root folder. On Fasthosts this is usually one of:

- `public_html` — the most common name on Linux Apache hosting
- `httpdocs` — used by some Fasthosts packages

Double-click the correct folder to open it. This is where your website files live. If you are unsure which one, check your Fasthosts control panel under Hosting → File Manager — it will show the correct root directory name.

**Important:** Make sure you are inside this folder before uploading. Files uploaded to the wrong location will not be served by the web server.

---

## Step 4 — Upload All Files

On the left-hand panel (your computer), navigate to the project folder on your machine — the folder containing `index.html` and all the other files.

Select all of the following files and folders, then drag them to the right-hand panel (the server):

### Files to upload at the root level:

| File | Notes |
|------|-------|
| `index.html` | Homepage |
| `treatments.html` | All treatments overview |
| `laser-hair-removal.html` | Treatment page |
| `laser-tattoo-removal.html` | Treatment page |
| `dermaplane-microneedling.html` | Treatment page |
| `carbon-laser-facial.html` | Treatment page |
| `seven-in-one-facial.html` | Treatment page |
| `prices.html` | Pricing page |
| `about.html` | About page |
| `faq.html` | FAQ page |
| `contact.html` | Contact / booking page |
| `privacy.html` | Privacy policy |
| `terms.html` | Terms and conditions |
| `contact.php` | Contact form handler |
| `.htaccess` | Server configuration |
| `robots.txt` | Search engine crawl rules |
| `sitemap.xml` | Sitemap for Google |

### Folders to upload (entire folder with all contents):

| Folder | Contents |
|--------|---------|
| `assets/` | Contains `css/`, `js/`, and `images/` subfolders |
| `assets/css/` | `style.css` — all site styles |
| `assets/js/` | `main.js` — all site JavaScript |
| `assets/images/` | All images (add real photos here when ready) |

**FileZilla tip:** To upload a folder with all its contents, right-click it on the left panel and choose **Upload**, or drag it across. FileZilla will recreate the folder structure automatically.

**Important:** The folder structure on the server must match exactly. `assets/css/style.css` on the server must be at that exact path — not `css/style.css` at the root.

---

## Step 5 — After Upload: Activate HTTPS Redirect

The `.htaccess` file ships with the HTTPS redirect commented out. This is deliberate — you should only uncomment it after confirming SSL is working, otherwise you can accidentally lock yourself out.

### Confirm SSL is active:

1. Go to Fasthosts control panel → **Hosting** → **SSL/TLS**
2. Check the SSL certificate for thelaserroomstratford.co.uk shows as **Active**
3. Visit `https://www.thelaserroomstratford.co.uk` in your browser — it should load without a certificate warning

### Uncomment the HTTPS redirect:

1. Download the `.htaccess` file from the server (right-click in FileZilla → Download) — or open the copy on your computer
2. Open it in a plain text editor (Notepad on Windows, TextEdit on Mac — make sure TextEdit is in plain text mode, not rich text)
3. Find the block that looks like this:

```
# HTTPS REDIRECT — uncomment the lines below AFTER SSL is confirmed active
# RewriteEngine On
# RewriteCond %{HTTPS} off
# RewriteRule ^(.*)$ https://www.%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
```

4. Remove the `#` at the start of each of the four lines so they look like this:

```
# HTTPS REDIRECT — uncomment the lines below AFTER SSL is confirmed active
RewriteEngine On
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://www.%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
```

5. Save the file
6. Re-upload it to the server (drag it back to the right panel in FileZilla, confirm overwrite)

### Test the redirect:

Visit `http://thelaserroomstratford.co.uk` (HTTP, no www) in your browser.

It should automatically redirect to `https://www.thelaserroomstratford.co.uk` (HTTPS, with www).

If it does, the redirect is working correctly.

---

## Booking System Setup — Supabase Database

The booking system uses **Supabase** (hosted PostgreSQL) as its database.
Complete these steps **before** the site goes live. You only do this once.

### Step A — Create a Supabase project

1. Go to **https://supabase.com** and sign in (or create a free account)
2. Click **New project**
3. Choose a name (e.g. `the-laser-room`) and a strong database password — **save this password somewhere safe**
4. Choose the region closest to your users: **West Europe (London)**
5. Click **Create new project** — it takes about 60 seconds to provision

### Step B — Run the setup SQL

1. In the Supabase dashboard, click **SQL Editor** in the left sidebar
2. Click **New query**
3. Open `setup.sql` from the project folder on your computer and paste its entire contents into the editor
4. Click **Run** (or press Ctrl+Enter)
5. You should see "Success. No rows returned." — the four tables are now created

### Step C — Get your connection details

1. In the Supabase dashboard, go to **Project Settings** (gear icon) → **Database**
2. Scroll to **Connection parameters** and note:
   - **Host** (looks like `db.abcdefghijkl.supabase.co`)
   - **Port** — use `5432`
   - **Database name** — `postgres`
   - **User** — `postgres`
   - **Password** — the one you set in Step A

### Step D — Update config.php

Open `booking/config.php` and replace the placeholder values:

```php
define('DB_HOST', 'db.YOUR_PROJECT_REF.supabase.co'); // ← your Host from above
define('DB_PASS', 'YOUR_SUPABASE_DATABASE_PASSWORD'); // ← your Password from above
```

Leave `DB_PORT`, `DB_NAME`, and `DB_USER` exactly as they are.

### Step E — Set the admin password

1. Upload `generate_password_hash.php` to your server root (it was in the project files)
2. Visit `https://www.thelaserroomstratford.co.uk/generate_password_hash.php` in your browser
3. It will display an UPDATE statement like:
   ```sql
   UPDATE admin_settings SET setting_value = '$2y$12$...' WHERE setting_key = 'admin_password';
   ```
4. Copy that statement
5. Paste it into the Supabase **SQL Editor** and click **Run**
6. **Delete `generate_password_hash.php`** from the server immediately — it serves no purpose after this step

### Step F — Verify PDO PostgreSQL is enabled on Fasthosts

PHP needs the `pdo_pgsql` extension to talk to Supabase. To check:

1. Create a temporary file `phpinfo.php` in your web root containing: `<?php phpinfo(); ?>`
2. Visit it in your browser and search for `pdo_pgsql` — it should show **enabled**
3. If it is not listed, contact Fasthosts support and ask them to enable the `pdo_pgsql` extension
4. Delete `phpinfo.php` once done

---

## Post-Upload Testing Checklist

Go through this checklist after upload to confirm everything is working:

- [ ] Homepage loads correctly at https://www.thelaserroomstratford.co.uk
- [ ] All navigation links work (check every page in the menu)
- [ ] Contact form submits successfully — test with a real email address and check info@thelaserroomstratford.co.uk receives it
- [ ] Mobile menu opens and closes correctly (test on a phone or use browser developer tools)
- [ ] All visual effects animate on the homepage — laser beams in hero, rainbow glow on buttons, cards animate on hover
- [ ] All six treatment pages are accessible and load correctly
- [ ] HTTPS redirect is working (visit http:// and confirm it redirects to https://)
- [ ] No mixed content warnings — open browser developer tools (F12), go to Console tab, check there are no warnings about mixed content or blocked resources
- [ ] Contact form auto-reply email arrives in the inbox of the address you tested with

---

## Troubleshooting

### .htaccess is not working / redirects not firing

Apache needs mod_rewrite enabled to process .htaccess redirect rules. On some Fasthosts packages this needs to be switched on. Contact Fasthosts support and ask them to confirm that mod_rewrite is enabled for your hosting package. They can check and enable it quickly.

### Contact form is not sending emails

1. Check PHP version in Fasthosts control panel — go to Hosting → PHP Settings and confirm it is set to PHP 7.4 or higher. If it is set lower, change it to 7.4 or 8.x.
2. Check spam/junk folder — the first email from a new server often ends up in spam.
3. If emails are still not arriving after checking both, contact Fasthosts to confirm outbound PHP mail is enabled on your package.

### Images not showing / broken image icons

The most common cause is the `assets/images/` folder not being uploaded, or it being uploaded to the wrong location. In FileZilla, navigate to `public_html/assets/images/` on the server and confirm the folder exists and contains your image files. Check the path matches exactly — it is case-sensitive on Linux servers (`Images` and `images` are different folders).

### Site loads but styles are missing (unstyled page)

The `assets/css/style.css` file did not upload or uploaded to the wrong location. Check `public_html/assets/css/style.css` exists on the server.

### Blank page or PHP error on contact.php

PHP version is likely below 7.4. Change it in Fasthosts control panel → PHP Settings.

---

*The Laser Room Stratford · thelaserroomstratford.co.uk*
