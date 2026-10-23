from django.db import models


class ResumeAccess(models.Model):
    full_name = models.CharField(max_length=120)
    organization = models.CharField(max_length=160)
    role = models.CharField(max_length=160)
    reason = models.TextField()
    contact_number = models.CharField(max_length=40)
    email = models.EmailField()
    organization_website = models.URLField(blank=True)
    accessed_at = models.DateTimeField(auto_now_add=True)
    revoked = models.BooleanField(default=False)

    class Meta:
        ordering = ('-accessed_at',)

    def __str__(self):
        return f'{self.full_name} — {self.organization}'
