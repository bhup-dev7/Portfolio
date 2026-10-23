from django.db import migrations, models


class Migration(migrations.Migration):
    dependencies = [('portfolio', '0002_certificate_experience_research_and_more')]
    operations = [migrations.CreateModel(
        name='ResumeAccess',
        fields=[
            ('id', models.BigAutoField(auto_created=True, primary_key=True, serialize=False, verbose_name='ID')),
            ('full_name', models.CharField(max_length=120)), ('organization', models.CharField(max_length=160)),
            ('role', models.CharField(max_length=160)), ('reason', models.TextField()),
            ('contact_number', models.CharField(max_length=40)), ('email', models.EmailField(max_length=254)),
            ('organization_website', models.URLField(blank=True)), ('accessed_at', models.DateTimeField(auto_now_add=True)),
            ('revoked', models.BooleanField(default=False)),
        ], options={'ordering': ('-accessed_at',)},
    )]
