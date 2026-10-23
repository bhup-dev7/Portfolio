from django.contrib import messages
from django.conf import settings
from django.http import FileResponse, Http404
from django.shortcuts import get_object_or_404, redirect, render
from django.urls import reverse
from django.utils import timezone
from pathlib import Path
import secrets
from urllib.parse import urlencode

from .forms import ContactForm, ResumeAccessForm
from .models import Certificate, ContactMessage, Education, Experience, Project, Research, Resume, ResumeAccess, Skill


def home(request):
    return render(request, 'portfolio/index.html', {
        'featured_projects': Project.objects.filter(featured=True)[:4],
        'project_count': Project.objects.count(),
        'skill_area_count': Skill.objects.values('category').distinct().count(),
        'education_entries': Education.objects.all(),
        'certificate_preview': Certificate.objects.all()[:3],
    })


def about(request):
    return render(request, 'portfolio/about.html', {'education_entries': Education.objects.all()})


def skills(request):
    grouped_skills = [(label, Skill.objects.filter(category=value)) for value, label in Skill.CATEGORY_CHOICES]
    return render(request, 'portfolio/skills.html', {'skill_groups': grouped_skills})


def projects(request):
    return render(request, 'portfolio/projects.html', {'projects': Project.objects.all()})


def project_detail(request, slug):
    return render(request, 'portfolio/project_detail.html', {
        'project': get_object_or_404(Project, slug=slug),
    })


def education(request):
    return render(request, 'portfolio/education.html', {'education_entries': Education.objects.all()})


def experience(request):
    return render(request, 'portfolio/experience.html', {'experience_entries': Experience.objects.all()})


def research(request):
    return render(request, 'portfolio/research.html', {'research_items': Research.objects.all()})


def certificates(request):
    return render(request, 'portfolio/certificates.html', {'certificate_items': Certificate.objects.all()})


def resume(request):
    form = ResumeAccessForm(request.POST or None)
    download_form = request.GET.get('action') == 'download' or request.POST.get('action') == 'download'
    token = request.GET.get('token')
    if request.method == 'GET' and not download_form and not token:
        return redirect('home')

    if request.method == 'POST' and download_form and form.is_valid():
        access = form.save(commit=False)
        access.save()
        return _resume_file_response(_resume_pdf_path(), as_attachment=True)

    if token:
        _resume_grant(request, token)
    response = render(request, 'portfolio/resume.html', {
        'form': form,
        'token': token,
        'download_form': download_form,
    })
    if token or download_form:
        response['Cache-Control'] = 'no-store, no-cache, must-revalidate, private'
        response['Pragma'] = 'no-cache'
    return response


def _resume_pdf_path():
    active_resume = Resume.objects.filter(is_active=True).order_by('-updated_at').first()
    if active_resume and active_resume.is_pdf:
        path = Path(active_resume.file.path)
    else:
        path = Path(settings.MEDIA_ROOT) / settings.RESUME_FILE.strip()

    if not path.is_file() or path.suffix.lower() != '.pdf':
        raise Http404
    return path


def _resume_grant(request, token):
    grant = request.session.get('resume_access', {})
    if grant.get('token') != token or grant.get('expires', 0) < timezone.now().timestamp():
        raise Http404
    get_object_or_404(ResumeAccess, pk=grant.get('access_id'), revoked=False)

    return _resume_pdf_path()


def resume_viewer(request, token):
    _resume_grant(request, token)
    return redirect(f"{reverse('resume')}?{urlencode({'token': token})}")


def resume_preview(request):
    return _resume_file_response(_resume_pdf_path())


def resume_view(request, token):
    path = _resume_grant(request, token)
    return _resume_file_response(path, as_attachment=request.GET.get('download') == '1')


def _resume_file_response(path, as_attachment=False):
    response = FileResponse(
        path.open('rb'),
        content_type='application/pdf',
        as_attachment=as_attachment,
        filename=path.name,
    )
    response['Cache-Control'] = 'no-store, no-cache, must-revalidate, private'
    response['Pragma'] = 'no-cache'
    response['X-Content-Type-Options'] = 'nosniff'
    response['X-Frame-Options'] = 'SAMEORIGIN'
    return response


def contact(request):
    form = ContactForm(request.POST or None)
    if request.method == 'POST' and form.is_valid():
        if form.cleaned_data.get('website'):
            return redirect('contact')
        message = ContactMessage.objects.create(
            name=form.cleaned_data['name'], email=form.cleaned_data['email'],
            subject=form.cleaned_data['subject'], message=form.cleaned_data['message'],
        )
        form.send_notification(message)
        messages.success(request, 'Thank you. Your message has been received.')
        return redirect('contact')
    return render(request, 'portfolio/contact.html', {'form': form})
