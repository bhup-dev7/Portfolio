from django.db import models


class SiteMedia(models.Model):
    """The editable images used throughout the public site."""

    profile_photo = models.ImageField(upload_to='site/', blank=True, help_text='Main profile photo shown on the home page.')
    sidebar_photo = models.ImageField(upload_to='site/', blank=True, help_text='Small photo used in the navigation menu.')
    footer_photo = models.ImageField(upload_to='site/', blank=True, help_text='Photo shown in the footer.')
    social_preview = models.ImageField(upload_to='site/', blank=True, help_text='Image used when the site is shared on social media.')

    class Meta:
        verbose_name = 'site photos'
        verbose_name_plural = 'site photos'

    def save(self, *args, **kwargs):
        self.pk = 1
        super().save(*args, **kwargs)

    def __str__(self):
        return 'Site photos'
