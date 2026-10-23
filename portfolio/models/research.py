from django.db import models


class Research(models.Model):
    DIGITAL_HEALTH = 'digital_health'
    HEALTH_DATA_ANALYTICS = 'health_data_analytics'
    ML_HEALTH = 'ml_health'
    HIS = 'his'
    CDS = 'cds'
    COMMUNITY_HEALTH = 'community_health'
    CATEGORY_CHOICES = [
        (DIGITAL_HEALTH, 'Digital Health'),
        (HEALTH_DATA_ANALYTICS, 'Healthcare Data Analytics'),
        (ML_HEALTH, 'Machine Learning in Healthcare'),
        (HIS, 'Health Information Systems'),
        (CDS, 'Clinical Decision Support'),
        (COMMUNITY_HEALTH, 'Community Health'),
    ]
    ONGOING = 'ongoing'
    COMPLETED = 'completed'
    STATUS_CHOICES = [
        (ONGOING, 'Ongoing'),
        (COMPLETED, 'Completed'),
    ]
    title = models.CharField(max_length=250)
    category = models.CharField(max_length=30, choices=CATEGORY_CHOICES, default=DIGITAL_HEALTH)
    status = models.CharField(max_length=20, choices=STATUS_CHOICES, default=ONGOING)
    description = models.TextField(blank=True)
    methodology = models.TextField(blank=True)
    tools_used = models.CharField(max_length=300, blank=True)
    outcome = models.TextField(blank=True)
    link = models.URLField(blank=True)
    sort_order = models.PositiveIntegerField(default=0)

    class Meta:
        ordering = ['sort_order', '-id']
        verbose_name_plural = 'research items'

    def __str__(self):
        return self.title

    @property
    def tools_list(self):
        return [item.strip() for item in self.tools_used.split(',') if item.strip()]
