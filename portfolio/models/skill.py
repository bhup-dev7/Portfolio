from django.db import models


class Skill(models.Model):
    PROGRAMMING = 'programming'
    FRAMEWORKS = 'frameworks'
    DATA = 'data'
    HEALTH = 'health'
    TOOLS = 'tools'
    CATEGORY_CHOICES = [
        (PROGRAMMING, 'Programming'),
        (FRAMEWORKS, 'Frameworks & Web Development'),
        (DATA, 'Data & Databases'),
        (HEALTH, 'Health Informatics & Digital Health'),
        (TOOLS, 'Tools & Technologies'),
    ]
    name = models.CharField(max_length=120)
    category = models.CharField(max_length=30, choices=CATEGORY_CHOICES)
    proficiency = models.PositiveSmallIntegerField(null=True, blank=True)
    sort_order = models.PositiveIntegerField(default=0)

    class Meta:
        ordering = ['category', 'sort_order', 'name']
        verbose_name_plural = 'skills'

    def __str__(self):
        return self.name
