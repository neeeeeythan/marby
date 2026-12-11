# Deploying the Marby website to cPanel

This guide covers putting the Laravel site on cPanel shared hosting. There is no Node.js on the server, so the front-end assets are built on your computer and uploaded with everything else.

## 1. Requirements

| | Minimum |
|---|---|
| **PHP** | **8.3** (8.4 recommended). Set it in cPanel > *MultiPHP Manager* (or *Select PHP Version*). |
| PHP extensions | `ctype`, `curl`, `dom`, `fileinfo`, `filter`, `gd` (with WebP), `intl`, `mbstring`, `openssl`, `pdo_mysql`, `session`, `tokenizer`, `xml`, `zip` |
| Database | MySQL 8.0+ or MariaDB 10.6+ |
| Access | cPanel **Terminal** or SSH is strongly recommended. Without it, see [No terminal?](#no-terminal) |

Composer is pinned to PHP 8.3 (`config.platform.php` in `composer.json`), so `composer.lock` never pulls in packages that need a newer PHP than the server has. Do not remove that setting.

> On many cPanel hosts the `php` command in Terminal is an older version than the website uses. Check with `php -v`. If it is below 8.3, call the right binary directly, for example `/opt/cpanel/ea-php84/root/usr/bin/php artisan ...` (ask the host if unsure). The examples below just say `php`.

## 2. Build on your computer

From the `marby-web` folder:

```bash
composer install --no-dev --optimize-autoloader
npm ci && npm run build        # only needed if you changed CSS/JS; public/build is committed
```

Then make a zip of the `marby-web` folder **without** these:

- `node_modules/`
- `.env` (the server gets its own)
- `storage/logs/*`, `storage/framework/cache/*`, `storage/framework/sessions/*`, `storage/framework/views/*` (keep the empty folders)
- `public/storage` (the symlink; it is recreated on the server)
- `tests/`, `.git/` (optional, not needed on the server)

Keep `vendor/`, `public/build/`, and `public/css|js|fonts/filament/`.

> After deploying, run `composer install` locally again (without `--no-dev`) to get the test tools back.

## 3. Upload and point the domain

Upload the zip **outside** `public_html`, for example to `/home/USERNAME/marby`, and extract it there. The app code must not be inside the web root.

### Option A (recommended): point the domain to `/public`

In cPanel > *Domains*, click *Manage* for the domain and set the **Document Root** to:

```
/home/USERNAME/marby/public
```

That is all. Skip to step 4.

### Option B: the document root cannot be changed

Some hosts only allow `public_html` for the main domain. Then:

1. Copy **everything inside** `marby/public/` (including the hidden `.htaccess`) into `public_html/`.
2. Edit `public_html/index.php` so it points at the app folder and tells Laravel where the public files now live:

   ```php
   <?php

   use Illuminate\Foundation\Application;
   use Illuminate\Http\Request;

   define('LARAVEL_START', microtime(true));

   if (file_exists($maintenance = __DIR__.'/../marby/storage/framework/maintenance.php')) {
       require $maintenance;
   }

   require __DIR__.'/../marby/vendor/autoload.php';

   /** @var Application $app */
   $app = require_once __DIR__.'/../marby/bootstrap/app.php';

   $app->usePublicPath(__DIR__);

   $app->handleRequest(Request::capture());
   ```

3. On every later deploy, copy `marby/public/build/` (and the `filament` asset folders, if Filament was updated) into `public_html/` again.

## 4. Create the database

cPanel > *MySQL Databases*:

1. Create a database (cPanel will prefix it, for example `USERNAME_marby`).
2. Create a user with a strong password.
3. Add the user to the database with **ALL PRIVILEGES**.

## 5. Create `.env`

In `/home/USERNAME/marby`, copy `.env.example` to `.env` and set at least:

```dotenv
APP_NAME="Marby Food Ventures"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://www.marbyfoodventures.com.ph      # exact URL visitors use, with https
APP_KEY=                                          # filled by key:generate below

LOG_LEVEL=error

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=USERNAME_marby
DB_USERNAME=USERNAME_marbyuser
DB_PASSWORD="the database password"

SESSION_DRIVER=database
SESSION_SECURE_COOKIE=true
CACHE_STORE=database
QUEUE_CONNECTION=sync

# Email (for contact form notifications). Use the host's SMTP or a cPanel email account.
MAIL_MAILER=smtp
MAIL_HOST=mail.marbyfoodventures.com.ph
MAIL_PORT=465
MAIL_SCHEME=smtps
MAIL_USERNAME=no-reply@marbyfoodventures.com.ph
MAIL_PASSWORD="the mailbox password"
MAIL_FROM_ADDRESS=no-reply@marbyfoodventures.com.ph
MAIL_FROM_NAME="${APP_NAME}"

# First admin account (used once by the seeder below)
ADMIN_NAME="Marby Admin"
ADMIN_EMAIL=admin@marbyfoodventures.com.ph
ADMIN_PASSWORD=

# Admin address and two-factor login (see "Security" below)
ADMIN_PATH=marby-office
ADMIN_REQUIRE_2FA=true
```

`APP_URL` matters: image links and the sitemap are built from it. If images are broken after going live, check this first.

## 6. First-time setup commands

Run these in cPanel *Terminal* from `/home/USERNAME/marby`:

```bash
php artisan key:generate --force
php artisan migrate --force

# Production starting data: admin user, settings, the 6 product categories.
php artisan db:seed --class=AdminUserSeeder --force
php artisan db:seed --class=SettingSeeder --force
php artisan db:seed --class=CategorySeeder --force
```

- If `ADMIN_PASSWORD` is empty, the admin seeder prints a random password. Note it and change it after logging in.
- Do **not** run the full `db:seed` on production: `ProductSeeder`, `HeroSlideSeeder`, `TimelineEventSeeder` and `FaqSeeder` add **sample** content. Run them only if you want placeholder content to edit, or load real products with the legacy import (step 9).
- `SettingSeeder` fills in sample contact details. Replace them in the admin under *Website Settings*.

### Uploaded images (storage link)

```bash
php artisan storage:link
```

This creates `public/storage` pointing at `storage/app/public`, where admin uploads are saved.

**If symlinks are blocked** (the command fails, or images return 404 / 403):

1. Create the folder `public/storage` by hand (or `public_html/storage` with Option B).
2. In `.env`, set the absolute path to it:
   ```dotenv
   PUBLIC_STORAGE_PATH=/home/USERNAME/marby/public/storage
   ```
   Uploads are then saved straight into the web folder, so no symlink is needed.
3. If you already uploaded images before this change, move the contents of `storage/app/public/` into that folder.

### Cache for speed

```bash
php artisan optimize
php artisan filament:optimize
```

Run these again after **every** deploy or `.env` change. If something behaves oddly, clear everything with `php artisan optimize:clear` and `php artisan filament:optimize-clear`.

### Folder permissions

`storage/` and `bootstrap/cache/` must be writable by PHP. On most cPanel hosts the default `755` for folders and `644` for files is enough. If you see "Permission denied" in errors:

```bash
chmod -R 775 storage bootstrap/cache
```

## 7. Check the site

- Visit the home page, *About Us*, *Our Story* and *Contact*.
- Open a product category and a product.
- Send a test message through the contact form and confirm the email arrives at the address set in *Website Settings > Contact*.
- Log in at `/ADMIN_PATH` (for example `/marby-office`). `/admin` should now show the 404 page.
- Open *Edit profile* (avatar, top right) and set up the authenticator app.
- Check that `https://` loads with a padlock and that `/.env` gives *Forbidden*.
- Open `/sitemap.xml` and `/robots.txt`.
- Submit `https://YOUR-DOMAIN/sitemap.xml` in Google Search Console.

## Security

What is already built in:

- **Admin login:** 5 attempts per minute, then locked for a while. Passwords need 10+ characters with letters and numbers, and on the live site passwords found in known data breaches are refused.
- **Two-factor login:** each admin can turn it on in *Edit profile* with Google Authenticator, Microsoft Authenticator or similar. Recovery codes are shown once: save them somewhere safe. Set `ADMIN_REQUIRE_2FA=true` to make it mandatory.
- **Hidden admin address:** set `ADMIN_PATH`. It is not listed in `robots.txt`, and admin pages tell search engines not to index them.
- **Security headers** on every page (Content-Security-Policy, X-Frame-Options, nosniff, Referrer-Policy, HSTS on https). Inline scripts only run with a per-request nonce.
- **Contact form:** CSRF token, honeypot field, 5 messages per 10 minutes per visitor, all input escaped.
- **Uploads:** images only, re-encoded to WebP (this also strips anything hidden inside the file), and scripts cannot run from the uploads folder.
- **`.htaccess`** blocks hidden files (`.env`, `.git`) and backup files (`.sql`, `.log`, `.bak`).

Your part on the live site:

- `APP_ENV=production` and `APP_DEBUG=false`. Never turn debug on in production: it shows passwords on error pages.
- Use https in `APP_URL`, and keep `SESSION_SECURE_COOKIE=true`.
- Keep `.env` outside `public_html` (Option A does this automatically).
- Turn on AutoSSL in cPanel, and the cPanel backups.
- Update packages now and then on your computer (`composer update`, `npm update`, `npm run build`), run the tests, then deploy.

## SEO

- Each product category has its own page (`/products/bread` and so on) with every product, so Google can index them. The pop-up on the homepage still works as before.
- Titles and descriptions per page: *Website Settings > SEO* in the admin.
- Structured data for Google: Bakery, WebSite, breadcrumbs, product lists.
- Social sharing image: `public/images/og-image.jpg` (1200x630). Replace the file to change it.
- Only the live site (`APP_ENV=production`) is indexable. Any other environment sends `noindex` and a robots.txt that blocks everything, so a staging copy never shows up in Google.
- After launch: submit `/sitemap.xml` in Google Search Console and check the *Pages* report after a few days.

## 8. Deploying updates later

1. Build locally (step 2).
2. Upload and overwrite the changed files. Never overwrite the server's `.env` or `storage/app/public/` (uploaded images).
3. In Terminal:
   ```bash
   php artisan down
   php artisan migrate --force
   php artisan optimize
   php artisan filament:optimize
   php artisan up
   ```
4. With Option B, copy `public/build/` into `public_html/` again.

## 9. Importing products from the old site

The command `php artisan marby:import-legacy` copies products from the old site's database. It is safe to run more than once: products are matched by their old ID and updated, not duplicated.

1. **Get the old data.** Export the old site's database (phpMyAdmin > Export) and import it into a new database, for example `USERNAME_marbyold`. Download the old `/img/` folder and upload it somewhere on the server, for example `/home/USERNAME/marby-old-img`.
2. **Add the connection** to `.env`:
   ```dotenv
   LEGACY_DB_HOST=localhost
   LEGACY_DB_DATABASE=USERNAME_marbyold
   LEGACY_DB_USERNAME=USERNAME_marbyuser
   LEGACY_DB_PASSWORD="..."
   LEGACY_PRODUCTS_TABLE=products
   LEGACY_IMAGES_PATH=/home/USERNAME/marby-old-img
   ```
3. **Match the column names.** Open `config/legacy.php` and set the old table's column names under `columns`, and old category names under `categories`. This is the only file to change.
4. **Preview first:**
   ```bash
   php artisan optimize:clear
   php artisan marby:import-legacy --dry-run
   ```
5. **Import:**
   ```bash
   php artisan marby:import-legacy
   php artisan optimize
   ```

What the import does:

- Creates missing categories, matching names like `BREAD` to the existing *Bread*.
- Copies each image, resized and saved as WebP, to `products/legacy-{id}.webp`.
- New products are shown on the website with prices hidden. Turn prices on per product in the admin.
- On re-runs, name, size, price and ingredients are refreshed from the old data. Choices made in the admin (hidden/shown, show price, order, photo edits) are kept.
- Use `--refresh-images` to copy all images again, and `--images=/other/path` to use a different image folder.

## No terminal?

If the host gives neither Terminal nor SSH, use cPanel > *Cron Jobs* to run each command once:

1. Add a cron job set to run every minute, with a command like:
   ```
   cd /home/USERNAME/marby && /usr/local/bin/php artisan migrate --force >> storage/logs/cron.log 2>&1
   ```
2. Wait a minute, check `storage/logs/cron.log`, then **delete the cron job**.
3. Repeat for each command.

Ask the host for the correct PHP 8.3+ path if `/usr/local/bin/php` is older.

## Troubleshooting

| Problem | Check |
|---|---|
| "500 Server Error" | `storage/logs/laravel.log`. Common causes: wrong DB details in `.env`, missing `APP_KEY`, `storage/` not writable, PHP below 8.3. |
| Blank page or "Composer detected issues in your platform" | The site is running on PHP below 8.3. Change it in *MultiPHP Manager*. |
| Product images broken | `APP_URL` must match the real address (http vs https, www vs no www). Then check the storage link, or use `PUBLIC_STORAGE_PATH`. |
| Admin page unstyled | The `public/css/filament` and `public/js/filament` folders are missing; upload them, or run `php artisan filament:assets`. |
| Contact emails not arriving | The `MAIL_*` settings, and *Website Settings > Contact > Send new inquiries to*. Messages are always saved under *Inquiries* in the admin even if email fails. |
| Changes to `.env` ignored | Run `php artisan optimize` again; the config is cached. |
