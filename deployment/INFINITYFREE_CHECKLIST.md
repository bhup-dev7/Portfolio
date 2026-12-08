# InfinityFree readiness checklist

## Before upload

- [ ] Review `database/portfolio.sql`.
- [ ] Create `.env` without committing it.
- [ ] Use a long, unique `PHP_ADMIN_PASSWORD`.
- [ ] Identify the media and resume files required in production.

## Hosting panel

- [ ] Add `bhupendraneupane.info.np` to the hosting account.
- [ ] Confirm host `sql103.infinityfree.com`.
- [ ] Confirm database `if0_43629019_Portfolio`.
- [ ] Confirm user `if0_43629019` has access.
- [ ] Import `database/portfolio.sql` successfully.
- [ ] Enable free SSL before forcing HTTPS.

## File Manager / FTP

- [ ] Put `index.php` and `.htaccess` directly in the document root.
- [ ] Upload `app/`, `admin/`, `templates/`, `assets/`, and `media/`.
- [ ] Keep `.env`, SQL files, SQLite files, backups, and logs inaccessible.
- [ ] Do not upload `.git/` or `.vscode/`.

## Verification

- [ ] Homepage and clean routes load over HTTPS.
- [ ] Assets, media, and resume preview/download work.
- [ ] Contact form rejects invalid or forged submissions.
- [ ] Admin login works with the configured password.
- [ ] `/robots.txt` contains the production sitemap URL.
- [ ] `/sitemap.xml` contains `https://bhupendraneupane.info.np` URLs.
- [ ] No password appears in page source or browser requests.
- [ ] PHP errors are logged privately, not displayed to visitors.
