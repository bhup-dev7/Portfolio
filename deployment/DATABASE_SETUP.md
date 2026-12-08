# Database setup

## Local SQLite

The existing `db.sqlite3` file is the local fallback:

```dotenv
APP_ENV=local
APP_URL=http://127.0.0.1:8000
DB_CONNECTION=sqlite
DB_HOST=
```

The SQLite file is ignored by Git and should not be uploaded as production data.

## InfinityFree MySQL

1. Create the account database in InfinityFree vPanel.
2. Open phpMyAdmin and select `if0_43629019_Portfolio`.
3. Import `database/portfolio.sql`.
4. Create the production `.env` with the vPanel credentials.
5. Set `DB_CONNECTION=mysql` and `DB_HOST=sql103.infinityfree.com`.

The schema uses InnoDB, `utf8mb4`, prepared-statement-compatible types, and indexes used by the application. It does not include `CREATE DATABASE` because InfinityFree controls database creation.

## Data migration

The schema creates tables but does not invent portfolio records. Export trusted local records with a reviewed migration process or recreate them through `/admin/` after deployment. Review all content before importing it into production.
