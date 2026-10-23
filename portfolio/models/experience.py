from django.db import models


class Experience(models.Model):
    CLINICAL = 'clinical'
    PROFESSIONAL = 'professional'
    VOLUNTEER = 'volunteer'
    TYPE_CHOICES = [
        (CLINICAL, 'Clinical Training'),
        (PROFESSIONAL, 'Professional'),
        (VOLUNTEER, 'Volunteer'),
    ]
    organization = models.CharField(max_length=200)
    position = models.CharField(max_length=200)
    location = models.CharField(max_length=180, blank=True)
    start_date = models.CharField(max_length=60, blank=True)
    end_date = models.CharField(max_length=60, blank=True)
    experience_type = models.CharField(max_length=20, choices=TYPE_CHOICES, default=PROFESSIONAL)
    summary = models.TextField(blank=True)
    responsibilities = models.TextField(blank=True, help_text='One responsibility or achievement per line.')
    tools_used = models.CharField(max_length=300, blank=True)
    sort_order = models.PositiveIntegerField(default=0)

    class Meta:
        ordering = ['sort_order']
        verbose_name_plural = 'experience entries'

    def __str__(self):
        return f'{self.position} - {self.organization}'

    @property
    def responsibility_list(self):
        return [line.strip() for line in self.responsibilities.splitlines() if line.strip()]

    @property
    def tools_list(self):
        return [item.strip() for item in self.tools_used.split(',') if item.strip()]
