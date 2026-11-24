# Muthukuda Constructions

Laravel 10 website for Muthukuda Engineering & Construction. The five public pages use Blade, with CSS and JavaScript served from `public/`. The site does not need a database or a Node.js build.

## Run locally on Windows

Install PHP 8.1–8.3 and Composer. In VS Code, open this folder and run these commands from PowerShell.

```powershell
composer install --no-dev
Copy-Item .env.example .env
php artisan key:generate
php artisan serve
```

Open http://127.0.0.1:8000. The quote form opens a draft addressed to the company in the visitor's email app. The visitor reviews the draft and sends it there.

## Update the site

- Edit project galleries, services and testimonials in `resources/content/site.json`.
- Store images in `public/assets/`. Keep hero video at `public/vid1.mp4`.
- Edit page templates in `resources/views/` and styles in `public/css/site.css`.

## Deploy to PHP hosting

Set your site's document root to the project's `public/` directory. Run `composer install --no-dev --optimize-autoloader`, create `.env` from `.env.example` for a fresh install, generate the application key, set `APP_ENV=production` and `APP_DEBUG=false`, and set `APP_URL` to the public HTTPS address. Make `storage/` and `bootstrap/cache/` writable by the PHP process.
