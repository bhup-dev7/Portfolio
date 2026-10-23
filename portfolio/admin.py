from django.contrib import admin
from django.urls import reverse
from django.utils.html import format_html

from .models import Certificate, ContactMessage, Education, Experience, Project, Research, Resume, ResumeAccess, SiteMedia, SiteSettings, Skill

admin.site.site_header = 'Bhupendra Neupane Portfolio'
admin.site.site_title = 'Portfolio Admin'
admin.site.index_title = 'Portfolio maintenance center'


@admin.register(SiteSettings)
class SiteSettingsAdmin(admin.ModelAdmin):
    fields = ('availability_text',)
    list_display = ('availability_text',)

    def has_add_permission(self, request):
        return not SiteSettings.objects.exists() and super().has_add_permission(request)

    def has_delete_permission(self, request, obj=None):
        return False


@admin.register(SiteMedia)
class SiteMediaAdmin(admin.ModelAdmin):
    fields = (
        ('profile_photo', 'profile_preview'),
        ('sidebar_photo', 'sidebar_preview'),
        ('footer_photo', 'footer_preview'),
        ('social_preview', 'social_preview_image'),
    )
    readonly_fields = ('profile_preview', 'sidebar_preview', 'footer_preview', 'social_preview_image')

    def has_add_permission(self, request):
        return not SiteMedia.objects.exists() and super().has_add_permission(request)

    def has_delete_permission(self, request, obj=None):
        return False

    @staticmethod
    def _preview(image):
        if not image or not image.name:
            return 'Using the default image'
        return format_html(
            '<a href="{}" target="_blank" rel="noopener">'
            '<img src="{}" alt="Current image" style="max-width:180px;max-height:110px;object-fit:cover;border:1px solid #d9e2e0;border-radius:8px;display:block;margin-bottom:6px">'
            'Open current image</a>',
            image.url,
            image.url,
        )

    @admin.display(description='Current profile photo')
    def profile_preview(self, obj):
        return self._preview(getattr(obj, 'profile_photo', None))

    @admin.display(description='Current sidebar photo')
    def sidebar_preview(self, obj):
        return self._preview(getattr(obj, 'sidebar_photo', None))

    @admin.display(description='Current footer photo')
    def footer_preview(self, obj):
        return self._preview(getattr(obj, 'footer_photo', None))

    @admin.display(description='Current social preview')
    def social_preview_image(self, obj):
        return self._preview(getattr(obj, 'social_preview', None))


@admin.register(Project)
class ProjectAdmin(admin.ModelAdmin):
    list_display = ('title', 'featured', 'sort_order', 'updated_at')
    list_editable = ('featured', 'sort_order')
    prepopulated_fields = {'slug': ('title',)}
    search_fields = ('title', 'description', 'health_concepts')
    fieldsets = (
        ('Overview', {'fields': ('title', 'slug', 'description', 'role', 'health_concepts')}),
        ('Case study', {'fields': ('problem_statement', 'objective', 'key_features', 'architecture_note', 'challenges', 'challenges_solution', 'outcome', 'lessons_learned')}),
        ('Tech & links', {'fields': ('tech_stack', 'image', 'live_demo_url', 'source_code_url', 'documentation_url')}),
        ('Display', {'fields': ('featured', 'sort_order')}),
    )


@admin.register(Skill)
class SkillAdmin(admin.ModelAdmin):
    list_display = ('name', 'category', 'proficiency', 'sort_order')
    list_filter = ('category',)
    list_editable = ('sort_order',)
    search_fields = ('name', 'category')


@admin.register(Education)
class EducationAdmin(admin.ModelAdmin):
    list_display = ('degree', 'institution', 'status', 'sort_order')
    list_editable = ('sort_order',)
    search_fields = ('degree', 'institution', 'location')


@admin.register(Experience)
class ExperienceAdmin(admin.ModelAdmin):
    list_display = ('position', 'organization', 'experience_type', 'sort_order')
    list_filter = ('experience_type',)
    list_editable = ('sort_order',)
    search_fields = ('position', 'organization', 'summary', 'tools_used')


@admin.register(Certificate)
class CertificateAdmin(admin.ModelAdmin):
    list_display = ('title', 'issuer', 'category', 'date', 'sort_order')
    list_filter = ('category',)
    list_editable = ('sort_order',)
    search_fields = ('title', 'issuer', 'relevance')


@admin.register(Research)
class ResearchAdmin(admin.ModelAdmin):
    list_display = ('title', 'category', 'status', 'sort_order')
    list_filter = ('category', 'status')
    list_editable = ('sort_order',)
    search_fields = ('title', 'description', 'methodology', 'tools_used')


@admin.register(ContactMessage)
class ContactMessageAdmin(admin.ModelAdmin):
    list_display = ('name', 'email', 'subject', 'created_at', 'is_read')
    list_filter = ('is_read',)
    actions = ('mark_as_read',)

    @admin.action(description='Mark selected messages as read')
    def mark_as_read(self, request, queryset):
        queryset.update(is_read=True)

@admin.register(Resume)
class ResumeAdmin(admin.ModelAdmin):
    list_display = ('title', 'is_active', 'updated_at', 'edit_link')
    list_display_links = ('title',)
    list_editable = ('is_active',)
    search_fields = ('title',)
    fieldsets = (
        ('Resume File', {'fields': ('file', 'is_active')}),
    )

    def get_form(self, request, obj=None, **kwargs):
        form = super().get_form(request, obj, **kwargs)
        form.base_fields['file'].widget.attrs['accept'] = '.pdf,.doc,.docx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document'
        return form

    class Media:
        css = {'all': ('portfolio/css/resume-admin.css',)}
        js = ('portfolio/js/resume-admin.js',)

    @admin.display(description='Actions')
    def edit_link(self, obj):
        url = reverse('admin:portfolio_resume_change', args=[obj.pk])
        return format_html('<a href="{}">Edit</a>', url)


@admin.register(ResumeAccess)
class ResumeAccessAdmin(admin.ModelAdmin):
    list_display = ('full_name', 'organization', 'role', 'email', 'accessed_at', 'revoked')
    list_filter = ('revoked', 'accessed_at')
    search_fields = ('full_name', 'organization', 'email', 'role')
    list_editable = ('revoked',)
