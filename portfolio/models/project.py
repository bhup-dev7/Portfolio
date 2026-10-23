from django.db import models
from django.urls import reverse
from django.utils.text import slugify


class Project(models.Model):
    title = models.CharField(max_length=180)
    slug = models.CharField(max_length=200, unique=True, db_index=True, blank=True)
    description = models.TextField()
    long_description = models.TextField(blank=True)
    problem_statement = models.TextField(blank=True)
    objective = models.TextField(blank=True)
    outcome = models.TextField(blank=True)
    role = models.CharField(max_length=180, blank=True)
    health_concepts = models.TextField(blank=True)
    tech_stack = models.CharField(max_length=500, blank=True)  # TODO: Populate through admin.
    key_features = models.TextField(blank=True, help_text='One feature per line.')
    architecture_note = models.CharField(max_length=300, blank=True, help_text='Arrow-separated stages, e.g. Frontend -> REST API -> Backend -> Database')
    challenges = models.TextField(blank=True)
    challenges_solution = models.TextField(blank=True)
    lessons_learned = models.TextField(blank=True)
    image = models.ImageField(upload_to='projects/', blank=True)  # TODO: Add project imagery through admin.
    live_demo_url = models.URLField(blank=True)  # TODO: Populate through admin.
    source_code_url = models.URLField(blank=True)  # TODO: Populate through admin.
    documentation_url = models.URLField(blank=True)
    featured = models.BooleanField(default=False, db_index=True)
    sort_order = models.PositiveIntegerField(default=0)
    created_at = models.DateTimeField(auto_now_add=True)
    updated_at = models.DateTimeField(auto_now=True)

    class Meta:
        ordering = ['-featured', 'sort_order', '-created_at']
        verbose_name_plural = 'projects'

    def __str__(self):
        return self.title

    def save(self, *args, **kwargs):
        base_slug = slugify(self.slug) or slugify(self.title) or 'project'
        candidate = base_slug
        counter = 1

        while Project.objects.filter(slug=candidate).exclude(pk=self.pk).exists():
            candidate = f'{base_slug}-{counter}'
            counter += 1

        self.slug = candidate
        super().save(*args, **kwargs)

    def get_absolute_url(self):
        slug = slugify(self.slug or self.title) or 'project'
        return reverse('project_detail', kwargs={'slug': slug})

    @property
    def tech_list(self):
        return [item.strip() for item in self.tech_stack.split(',') if item.strip()]

    @property
    def feature_list(self):
        return [line.strip() for line in self.key_features.splitlines() if line.strip()]

    @property
    def architecture_stages(self):
        return [stage.strip() for stage in self.architecture_note.split('->') if stage.strip()]
