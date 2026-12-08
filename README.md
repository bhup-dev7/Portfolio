# Bhupendra Neupane Portfolio

Plain PHP portfolio using PDO. MySQL is supported for InfinityFree deployment; the existing SQLite database remains the default local fallback so current content and records continue to work.

## Local setup

```powershell
php -S 127.0.0.1:8000 index.php
```

Open `http://127.0.0.1:8000` and `http://127.0.0.1:8000/admin/`.

Copy `.env.example` into your server environment and set `PHP_ADMIN_PASSWORD` to a long random value. Configure `DB_CONNECTION=mysql`, `DB_HOST`, `DB_NAME`, `DB_USER`, and `DB_PASSWORD` to use MySQL. Run `database/portfolio.sql` before importing existing records.

If DB_HOST is blank, the application reads the existing db.sqlite3 file. Uploaded files are served from media/; keep credentials and environment files outside the public web root.

## Deploy to PHP hosting

The application is a standard PHP site and can be deployed to InfinityFree or another Apache/PHP host. The detailed procedure is in `deployment/DEPLOYMENT_GUIDE.md`.

1. Create a MySQL database and database user in the hosting control panel.
2. Upload the repository contents to the domain document root, commonly `public_html/`.
3. Copy `.env.example` to `.env` and set the production `APP_URL`, `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASSWORD`, and a strong `PHP_ADMIN_PASSWORD`.
4. Import `database/portfolio.sql` using phpMyAdmin or the host's MySQL tool.
5. Copy the existing `db.sqlite3` data into MySQL, or add the portfolio records through `/admin/` after deployment.
6. Point the domain's DNS A record from the previous Cloudflare/GitHub deployment to the PHP host. If Cloudflare remains the DNS provider, change only the DNS record and keep proxy/SSL settings compatible with the host.
7. Enable the host's free SSL certificate and confirm `/`, `/experience/`, `/research/`, `/projects/`, `/resume/`, and `/admin/` load correctly.

The included `.htaccess` routes clean URLs through `index.php`, blocks direct access to environment, database, application, and log files, and sets `index.php` as the directory entry point.
