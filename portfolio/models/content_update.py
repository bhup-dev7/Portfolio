from django.db import models


class ContentUpdate(models.Model):
    """Singleton timestamp for the latest editable portfolio content change."""

    updated_at = models.DateTimeField(auto_now=True)

    class Meta:
        verbose_name = 'content update'
        verbose_name_plural = 'content updates'

    def __str__(self):
        return self.updated_at.isoformat()
