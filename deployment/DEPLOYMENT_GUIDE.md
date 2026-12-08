# InfinityFree deployment guide

This project is prepared for manual deployment to the document root of `bhupendraneupane.info.np`. It uses PDO and supports SQLite locally or MySQL in production.

## 1. Upload the project

Upload the repository contents, not the parent `Portfolio` folder itself. The document root must contain `index.php` and `.htaccess` directly, alongside `app/`, `admin/`, `templates/`, `assets/`, `media/`, and `storage/`.

Do not upload `.git/`, `.vscode/`, `db.sqlite3`, local backups, or development-only files. Create `.env` on the server from `.env.example`; never commit it.

## 2. Create and import the database

In InfinityFree vPanel, create or open the MySQL database and use the credentials supplied by the panel:

```text
Host: sql103.infinityfree.com
Database: if0_43629019_Portfolio
Username: if0_43629019
Password: your InfinityFree vPanel/MySQL password
```

Open phpMyAdmin, select `if0_43629019_Portfolio`, and import `database/portfolio.sql`. The SQL file intentionally does not create or switch databases because shared-hosting users do not have that permission.

## 3. Configure production

Create `.env` in the document root:

```dotenv
APP_ENV=production
APP_URL=https://bhupendraneupane.info.np
DB_CONNECTION=mysql
DB_HOST=sql103.infinityfree.com
DB_PORT=3306
DB_NAME=if0_43629019_Portfolio
DB_USER=if0_43629019
DB_PASSWORD=YOUR_INFINITYFREE_VPANEL_PASSWORD
PHP_ADMIN_PASSWORD=USE_A_LONG_UNIQUE_ADMIN_PASSWORD
```

Replace both placeholders. Server variables take precedence over `.env` when the host exposes them.

## 4. Verify the deployment

Test `/`, `/experience/`, `/research/`, `/projects/`, `/resume/`, `/contact/`, `/admin/`, `/robots.txt`, and `/sitemap.xml`. Submit valid and invalid contact forms, confirm admin login, and verify media and resume files.

If a database error appears, verify the host, database name, username, password, and that the correct database was selected before importing the SQL file. InfinityFree may restrict some PHP extensions and outbound email; contact messages are stored in MySQL and do not require SMTP.

## 5. Domain and HTTPS

Add `bhupendraneupane.info.np` in the InfinityFree panel, follow the exact DNS records or nameservers they provide, and enable the free SSL certificate. If Cloudflare remains the DNS provider, change only the DNS records supplied by the host and use a compatible SSL mode. This project does not modify DNS automatically.
