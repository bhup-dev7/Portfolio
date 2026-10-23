from pathlib import Path
from datetime import datetime

from django.conf import settings
from django.db import OperationalError, ProgrammingError
from django.utils import timezone

from .models import Certificate, ContentUpdate, Experience, Research, Resume, SiteMedia, SiteSettings

HERO_PHOTO_PATH = 'portfolio/img/bhupendra.jpg'
ABOUT_PHOTO_PATH = 'portfolio/img/bhupendra-about.jpg'
PROFILE_PHOTO_PATH = 'portfolio/img/footer-photo.png'
SIDEBAR_PHOTO_PATH = 'portfolio/img/footer-event-photo.jpeg'
FOOTER_PHOTO_PATH = 'portfolio/img/footer-event-photo.jpeg'
SOCIAL_PREVIEW_PATH = 'portfolio/img/bhupendra.jpg'


def _month_year(value):
    if not value:
        return ''
    try:
        return datetime.fromisoformat(str(value)).strftime('%B %Y')
    except ValueError:
        return str(value)


def site_settings(request):
    active_resume = Resume.objects.filter(is_active=True).order_by('-updated_at').first()
    resume_path = active_resume.file.name if active_resume and active_resume.file else settings.RESUME_FILE.strip()
    resume_exists = bool(resume_path) and (Path(settings.MEDIA_ROOT) / resume_path).is_file()
    hero_photo_exists = (Path(settings.BASE_DIR) / 'portfolio' / 'static' / HERO_PHOTO_PATH).is_file()
    about_photo_exists = (Path(settings.BASE_DIR) / 'portfolio' / 'static' / ABOUT_PHOTO_PATH).is_file()
    portfolio_settings = SiteSettings.objects.filter(pk=1).first()
    try:
        site_media = SiteMedia.objects.filter(pk=1).first()
    except (OperationalError, ProgrammingError):
        site_media = None
    try:
        content_update = ContentUpdate.objects.filter(pk=1).first()
    except (OperationalError, ProgrammingError):
        # Keep older deployments working until migration 0011 is applied.
        content_update = None
    last_updated = _month_year(settings.LAST_UPDATED)
    if content_update and content_update.updated_at:
        last_updated = timezone.localtime(content_update.updated_at).strftime('%B %Y')

    def image_url(field_name, fallback):
        image = getattr(site_media, field_name, None) if site_media else None
        return image.url if image and image.name else fallback
    availability_text = (
        portfolio_settings.availability_text
        if portfolio_settings
        else settings.AVAILABILITY_TEXT or SiteSettings.DEFAULT_AVAILABILITY_TEXT
    )
    return {
        'SITE_URL': settings.SITE_URL,
        'AVAILABILITY_TEXT': availability_text,
        'AVAILABILITY_ACTIVE': settings.AVAILABILITY_ACTIVE,
        'RESUME_FILE': resume_path if resume_exists else '',
        'MEDIA_URL': settings.MEDIA_URL,
        'LAST_UPDATED': last_updated,
        'HERO_PHOTO': HERO_PHOTO_PATH if hero_photo_exists else '',
        'ABOUT_PHOTO': ABOUT_PHOTO_PATH if about_photo_exists else '',
        'PROFILE_PHOTO': image_url('profile_photo', PROFILE_PHOTO_PATH),
        'SIDEBAR_PHOTO': image_url('sidebar_photo', SIDEBAR_PHOTO_PATH),
        'FOOTER_PHOTO': image_url('footer_photo', FOOTER_PHOTO_PATH),
        'SOCIAL_PREVIEW': image_url('social_preview', SOCIAL_PREVIEW_PATH),
        'NAV_HAS_EXPERIENCE': Experience.objects.exists(),
        'NAV_HAS_CERTIFICATES': Certificate.objects.exists(),
        'NAV_HAS_RESEARCH': Research.objects.exists(),
    }
