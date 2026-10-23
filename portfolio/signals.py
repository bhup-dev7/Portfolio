from django.db import OperationalError, ProgrammingError
from django.db.models.signals import post_delete, post_save
from django.dispatch import receiver
from django.utils import timezone

from .models import Certificate, ContentUpdate, Education, Experience, Project, Research, Resume, SiteMedia, SiteSettings, Skill


TRACKED_MODELS = (Certificate, Education, Experience, Project, Research, Resume, SiteMedia, SiteSettings, Skill)


def touch_content_update():
    try:
        ContentUpdate.objects.update_or_create(
            pk=1,
            defaults={'updated_at': timezone.now()},
        )
    except (OperationalError, ProgrammingError):
        # The tracker table is created by migration 0011.
        pass


@receiver(post_save)
def record_content_save(sender, **kwargs):
    if sender in TRACKED_MODELS:
        touch_content_update()


@receiver(post_delete)
def record_content_delete(sender, **kwargs):
    if sender in TRACKED_MODELS:
        touch_content_update()
