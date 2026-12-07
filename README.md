# Shanischare Multiple Campus website

Laravel 13 website with its own admin panel. MySQL, Tailwind 4, Vite.

## Run it locally

```powershell
composer install
npm install
npm run build
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

- Website: http://localhost:8000
- Admin: http://localhost:8000/admin (login is `ADMIN_EMAIL` / `ADMIN_PASSWORD` in `.env`)
- Tests: `php artisan test` (uses the MySQL database `shanischare_test`)

## How it works

- **Content** lives in MySQL: notices, news, events, programs, pages, team, gallery, downloads, inquiries, settings.
- **Admin panel**: `config/admin.php` describes every section (fields, rules, list columns). One controller, `Admin\ResourceController`, runs them all. To add a field, add a column in a migration and one line in that config.
- **Cache**: every public page reads from the cache (10 minutes). Any save in the admin clears it, so changes show at once. Scheduled notices appear within 10 minutes of their time.
- **Dates**: shown in Bikram Sambat (BS), with AD on hover. `bs_date()` in `app/helpers.php`.
- **Design**: one typeface (Erode, served from `resources/fonts`, with Martel for Nepali letters), sand paper and the cobalt from the logo. Home page settings (headline, photos, the big figure, the GPA discounts) are in Admin > Settings.
- **Uploads**: photos wider than 1800px are shrunk to WebP on upload (`app/Support/Upload.php`).

## Before going live

1. Check every fact with the campus office. The seed data (text, people, notices, news and photos in `database/seeders/`) came from the campus's old website through the Internet Archive in Dec 2026, because the site was down. History and programs came from Edusanjal and CollegeNP.
2. 12 of the 21 notices have their scanned letter attached. The archive kept only the titles of the other 9 (mostly 2082 BS). Attach their letters in the admin.
3. Each gallery album has only its cover photo. Upload the rest in the admin.
4. "Mission and Vision" was written from the Campus Chief's and Chairman's messages. Ask the campus to confirm it.
5. On the server: `APP_ENV=production`, `APP_DEBUG=false`, a strong `ADMIN_PASSWORD`, then `php artisan optimize`.
