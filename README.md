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

Open `http://127.0.0.1:8000` and `/admin/`. Set `SECRET_KEY`, `DEBUG=False`, `ALLOWED_HOSTS`, email values, and `SITE_URL` in production. Resume files belong under `media/` and are enabled through `RESUME_FILE`. SQLite is suitable for development; hosted deployments need persistent storage or Postgres.

## Deployment

Render build command: `pip install -r requirements.txt && python manage.py collectstatic --noinput && python manage.py migrate`. Start command: `gunicorn config.wsgi:application`. Configure the variables in `.env.example`; use persistent disk or Postgres for production data.

PythonAnywhere: upload the project, create a virtualenv, install `requirements.txt`, configure the WSGI file to point at `config.wsgi.application`, set environment variables, map `/static/` to `staticfiles/`, run migrations, and collect static files.
