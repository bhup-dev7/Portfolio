from django.db import migrations, models


def create_content_update(apps, schema_editor):
    content_update = apps.get_model('portfolio', 'ContentUpdate')
    content_update.objects.get_or_create(pk=1)


class Migration(migrations.Migration):

    dependencies = [
        ('portfolio', '0010_sitesettings'),
    ]

    operations = [
        migrations.CreateModel(
            name='ContentUpdate',
            fields=[
                ('id', models.BigAutoField(auto_created=True, primary_key=True, serialize=False, verbose_name='ID')),
                ('updated_at', models.DateTimeField(auto_now=True)),
            ],
            options={
                'verbose_name': 'content update',
                'verbose_name_plural': 'content updates',
            },
        ),
        migrations.RunPython(create_content_update, migrations.RunPython.noop),
    ]
