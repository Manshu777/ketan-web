# Ketan Grover Photography

A photography and film portfolio website with a private content panel. The public site is Blade, Tailwind CSS, Alpine.js, GSAP, Lenis, Swiper and PhotoSwipe. The application is Laravel 13 on PHP 8.3 or newer, with session login and MySQL in production.

The biography, phone number, address, owner portrait and gallery are starter content. Replace them before launch. Experience and client counts stay hidden until both a label and a value are saved in settings.

## Requirements

- PHP 8.3 or newer, with GD (JPEG and WebP) and EXIF
- Composer
- Node.js 20 or newer
- MySQL 8 for production
- FFmpeg is not required

## Local setup

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
php artisan serve
```

The seeded database uses SQLite so the site can run before MySQL credentials exist. For MySQL, create a database named `ketangrover`, then set these values in `.env` and run the migrations again:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ketangrover
DB_USERNAME=root
DB_PASSWORD=
```

Open the site at `http://127.0.0.1:8000`. The admin panel is at `/admin`.

| Account | Email | Password | Access |
| --- | --- | --- | --- |
| Administrator | admin@ketangrover.test | password | Everything, including settings and accounts |
| Editor | editor@ketangrover.test | password | Content only |

Change both passwords immediately. Public registration is disabled.

## What is seeded

- The photography category tree, homepage sections, services, about page, privacy starter text and terms starter text
- Sample photographs stored locally from Unsplash images in `database/seeders/fixtures`
- A generated title-card MP4 used as the sample films
- Four sample testimonials, marked as sample content and removable from the panel

The owner portrait is a stock photograph, not a portrait of Ketan Grover. Sample films and testimonials are labelled on the public site. Inactive YouTube and Vimeo records exist only as examples of those link types.

`php artisan db:seed` skips the photograph and film files while PHPUnit is running.

## Admin panel

Administrators and editors can manage categories, photographs, videos, the hero, homepage sections, the about page, services, team members, testimonials and enquiries. Administrators can also manage settings, accounts and the activity log.

Categories can be nested. A category that still has subcategories or media cannot be deleted. Photographs are stored as a private original plus public WebP variants at 400, 800, 1200 and 1920 pixels, never larger than the source. Set `MEDIA_PROCESS_ASYNC=true` and run `php artisan queue:work` if uploads should be processed in the background. Set `MEDIA_DISK=r2` and the `R2_*` keys in `.env` to publish variants to Cloudflare R2, or use `MEDIA_DISK=s3` for AWS/S3-compatible storage.

Enquiries are stored without an account. The form uses a honeypot, a short timing check and a rate limit. Email notification is off until “Notify enquiries” is enabled in settings.

## Tests

```bash
php artisan test
```

The test suite uses an in-memory SQLite database.

## Production

1. Set `APP_ENV=production` and `APP_DEBUG=false`.
2. Set `APP_URL` to the public site address.
3. Use MySQL and a long `APP_KEY` generated on the server.
4. Point the web root at `public`.
5. Run `php artisan migrate --force`, `php artisan storage:link` and `npm run build`.
6. Replace the starter password, contact details, logos, portrait, biography and sample media.
7. Review the privacy and terms pages. The seeded text is a starting point, not legal advice.
8. If image processing is queued, run a queue worker. A scheduler is not required for the public site.
9. Serve `/storage` through the storage link, or through the CDN when `MEDIA_DISK=s3`.

`php artisan config:cache`, `route:cache` and `view:cache` are appropriate after the environment is final.
