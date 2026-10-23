from django.core.exceptions import ValidationError
from django.db import models


def validate_resume_file(value):
    allowed_extensions = ('.pdf', '.doc', '.docx')
    if not value.name.lower().endswith(allowed_extensions):
        raise ValidationError('Upload a PDF, DOC, or DOCX resume file.')


class Resume(models.Model):
    title = models.CharField(max_length=200, default='Resume')
    file = models.FileField(upload_to='resume/', validators=[validate_resume_file], help_text='Upload a PDF, DOC, or DOCX file. Replace it here whenever the resume is updated.')
    career_objective = models.TextField(blank=True)
    education = models.TextField(blank=True)
    organizational_experience = models.TextField(blank=True)
    projects = models.TextField(blank=True)
    technical_skills = models.TextField(blank=True)
    research_writing = models.TextField(blank=True)
    languages = models.TextField(blank=True)
    is_active = models.BooleanField(default=True)
    created_at = models.DateTimeField(auto_now_add=True)
    updated_at = models.DateTimeField(auto_now=True)

    class Meta:
        ordering = ['-is_active', '-updated_at']
        verbose_name = 'resume'
        verbose_name_plural = 'resumes'

    def __str__(self):
        return self.title

    @property
    def is_pdf(self):
        return bool(self.file and self.file.name.lower().endswith('.pdf'))

    @property
    def has_editable_sections(self):
        return any(getattr(self, field) for field in (
            'career_objective', 'education', 'organizational_experience',
            'projects', 'technical_skills', 'research_writing', 'languages',
        ))

    def clean(self):
        super().clean()
        if self.is_active and Resume.objects.filter(is_active=True).exclude(pk=self.pk).exists():
            raise ValidationError('Only one resume can be active at a time.')

    def save(self, *args, **kwargs):
        self.full_clean()
        return super().save(*args, **kwargs)
