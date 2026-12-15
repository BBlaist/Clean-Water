# Clean-Water

Clean Water is a donation website built with Laravel, Blade, Tailwind CSS, and Vite. You can browse projects, create an account, and view your receipts and yearly recap.

## Requirements

- **PHP 8.4.1 or later** with the Laravel extensions and `pdo_sqlite` enabled. This PHP version is required by the current Composer lockfile. [Laravel server requirements](https://laravel.com/docs/13.x/deployment#server-requirements)
- **Composer 2** for PHP dependencies. [Get Composer](https://getcomposer.org/download/)
- **Node.js 22.12 or later** and npm on the computer that builds the frontend. [Vite requirements](https://v8.vite.dev/guide/)
- **Git** to clone the project. You can also download the repository as a ZIP and open the extracted folder.

For the Herd option, install and start Laravel Herd first. [Get Laravel Herd](https://herd.laravel.com/)

## Set up the project locally

Clone the repository and open the folder that contains `artisan`.

```bash
git clone https://github.com/BBlaist/Clean-Water.git clean-water
cd clean-water
```

Create your local `.env` and SQLite database file. Run the block for your terminal.

**Windows PowerShell**

```powershell
if (-not (Test-Path .env)) { Copy-Item .env.example .env }
if (-not (Test-Path database/database.sqlite)) {
    New-Item -ItemType File database/database.sqlite | Out-Null
}
```

**macOS or Linux**

```bash
test -f .env || cp .env.example .env
touch database/database.sqlite
```

Keep `DB_CONNECTION=sqlite` in `.env`. Laravel uses `database/database.sqlite` when `DB_DATABASE` is unset.

Install the PHP dependencies. On a fresh setup, generate the app key and create the database tables, then install the frontend dependencies.

```bash
composer install
php artisan key:generate
php artisan migrate
npm install
```

### Option 1 — Run with Laravel Herd

From the project folder, link the site and enable HTTPS. [Herd site commands](https://herd.laravel.com/docs/windows/advanced-usage/command-line#herd-link) · [Herd HTTPS setup](https://herd.laravel.com/docs/windows/sites/securing-sites)

```bash
herd link clean-water
herd secure clean-water
```

Update `APP_URL` in `.env` to match the Herd address.

```dotenv
APP_URL=https://clean-water.test
```

Start Vite and leave the terminal open while you develop.

```bash
npm run dev
```

Open [https://clean-water.test](https://clean-water.test).

### Option 2 — Run with PHP locally

Set the local address in `.env`.

```dotenv
APP_URL=http://127.0.0.1:8000
```

Build the frontend and start Laravel's local development server.

```bash
npm run build
php artisan serve --host=127.0.0.1 --port=8000
```

Open [http://127.0.0.1:8000](http://127.0.0.1:8000). Run `npm run build` again after changing the CSS or JavaScript.

## Deploy to a PHP host

Use a host with PHP, Composer, PDO SQLite, and terminal or SSH access. The production web server serves Laravel through the project's `public/` directory. [Laravel deployment guide](https://laravel.com/docs/13.x/deployment)

1. Build the CSS and JavaScript from the version you are deploying. You can run these commands on your own computer.

   ```bash
   npm install
   npm run build
   ```

2. Upload or clone the application on the server and copy the built `public/build/` directory into it. Set the domain's document root to the project's `public/` directory and enable HTTPS. Configure the web server to route requests such as `/profile` through `public/index.php`. On Apache, the repository includes `public/.htaccess` for routing.

3. In the server's project folder, prepare `.env` and the SQLite database file.

   ```bash
   test -f .env || cp .env.example .env
   touch database/database.sqlite
   ```

   Update these values in `.env` and replace `example.com` with your domain.

   ```dotenv
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://example.com
   DB_CONNECTION=sqlite
   ```

   Give the PHP process write access to `storage/`, `bootstrap/cache/`, and the SQLite database and its directory.

4. Install the production PHP dependencies.

   ```bash
   composer install --no-dev --optimize-autoloader
   ```

   Generate the application key once for a fresh deployment.

   ```bash
   php artisan key:generate --force
   ```

   Apply the migrations and open your domain.

   ```bash
   php artisan migrate --force
   ```

For later deployments, keep the server's `.env`, application key, and database file. Install dependencies, update the built assets, and run `php artisan migrate --force` when deploying updates. Keep `public/hot` local so the hosted site loads the files in `public/build/`.

## Try the site

Open `/register` to create an account. Use `/login` to sign in, then open `/profile` for your account or `/profile/receipts` for your receipts. A fresh SQLite database starts with empty project and receipt lists.
