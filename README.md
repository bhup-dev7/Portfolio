# Bhupendra Neupane Portfolio

Plain PHP 8.4 portfolio using PDO. MySQL 8.0 is supported for deployment; the existing SQLite database remains the default local fallback so current content and records continue to work.

## Local setup

```powershell
php -S 127.0.0.1:8000 index.php
```

Open `http://127.0.0.1:8000` and `http://127.0.0.1:8000/admin/`.

Copy .env.example into your server environment and set PHP_ADMIN_PASSWORD to a long random value. Configure DB_HOST, DB_NAME, DB_USER, and DB_PASSWORD to use MySQL 8.0. Run database/schema.mysql.sql before importing existing records.

If DB_HOST is blank, the application reads the existing db.sqlite3 file. Uploaded files are served from media/; keep credentials and environment files outside the public web root.
