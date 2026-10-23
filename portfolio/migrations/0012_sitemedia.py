from django.db import migrations, models


class Migration(migrations.Migration):

    dependencies = [
        ('portfolio', '0011_contentupdate'),
    ]

    operations = [
        migrations.CreateModel(
            name='SiteMedia',
            fields=[
                ('id', models.BigAutoField(auto_created=True, primary_key=True, serialize=False, verbose_name='ID')),
                ('profile_photo', models.ImageField(blank=True, help_text='Main profile photo shown on the home page.', upload_to='site/')),
                ('sidebar_photo', models.ImageField(blank=True, help_text='Small photo used in the navigation menu.', upload_to='site/')),
                ('footer_photo', models.ImageField(blank=True, help_text='Photo shown in the footer.', upload_to='site/')),
                ('social_preview', models.ImageField(blank=True, help_text='Image used when the site is shared on social media.', upload_to='site/')),
            ],
            options={
                'verbose_name': 'site photos',
                'verbose_name_plural': 'site photos',
            },
        ),
    ]
