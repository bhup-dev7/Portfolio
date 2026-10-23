from django.db import models


class Certificate(models.Model):
    HEALTHCARE = 'healthcare'
    DATA = 'data'
    PROGRAMMING = 'programming'
    PROFESSIONAL = 'professional'
    CATEGORY_CHOICES = [
        (HEALTHCARE, 'Healthcare'),
        (DATA, 'Data'),
        (PROGRAMMING, 'Programming'),
        (PROFESSIONAL, 'Professional'),
    ]
    title = models.CharField(max_length=220)
    issuer = models.CharField(max_length=200)
    date = models.CharField(max_length=60, blank=True)
    category = models.CharField(max_length=20, choices=CATEGORY_CHOICES, default=PROFESSIONAL)
    relevance = models.TextField(blank=True)
    credential_url = models.URLField(blank=True)
    sort_order = models.PositiveIntegerField(default=0)

    class Meta:
        ordering = ['sort_order', '-id']
        verbose_name_plural = 'certificates'

    def __str__(self):
        return self.title
