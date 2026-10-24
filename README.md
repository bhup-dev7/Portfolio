# Bhupendra Neupane Portfolio

Django portfolio for Bhupendra Neupane, a Health Informatics student and developer focused on practical digital-health solutions for Nepal.

## Local setup

```text
python -m venv .venv
.venv\Scripts\activate
pip install -r requirements.txt
copy .env.example .env
python manage.py migrate
python manage.py seed_portfolio
python manage.py runserver
```

Open http://127.0.0.1:8000 and `/admin/`.

Configure `SECRET_KEY`, `DEBUG`, `ALLOWED_HOSTS`, email settings, and `SITE_URL` using your environment variables. Resume files belong under `media/` and are enabled through `RESUME_FILE`.

SQLite is suitable for development. Hosted deployments should use persistent storage or PostgreSQL for production data.

## Deployment

### Render

Build command:

```text
pip install -r requirements.txt && python manage.py collectstatic --noinput && python manage.py migrate --noinput
```

Start command:

```text
gunicorn config.wsgi:application
```

Configure the environment variables from `.env.example`. The migration step must run before Gunicorn starts so database-backed pages have their PostgreSQL tables. Use persistent storage or PostgreSQL for production data.

### PythonAnywhere

Upload the project, create a virtual environment, install `requirements.txt`, configure the WSGI file to use `config.wsgi`, set environment variables, configure static files, run migrations, and collect static files.
