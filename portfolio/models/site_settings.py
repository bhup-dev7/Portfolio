from django.db import models


class SiteSettings(models.Model):
    DEFAULT_AVAILABILITY_TEXT = 'Open to Data Analyst & Health-Tech Internships, Remote Work, and Business Collaborations'

    availability_text = models.CharField(
        max_length=240,
        default=DEFAULT_AVAILABILITY_TEXT,
        help_text='Text displayed above your profile photo on the homepage.',
    )

    class Meta:
        verbose_name = 'portfolio settings'
        verbose_name_plural = 'portfolio settings'

    def save(self, *args, **kwargs):
        self.pk = 1
        super().save(*args, **kwargs)

    def __str__(self):
        return 'Portfolio settings'