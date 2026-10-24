from django.conf import settings
from django.conf.urls.static import static
from django.contrib import admin
from django.contrib.sitemaps.views import sitemap
from django.http import Http404
from django.http import HttpResponse
from django.views.generic import RedirectView
from django.urls import include, path, re_path
import re

from portfolio.sitemaps import ProjectSitemap, StaticViewSitemap

sitemaps = {'static': StaticViewSitemap, 'projects': ProjectSitemap}


def robots_txt(request):
    lines = ['User-agent: *', 'Allow: /', f"Sitemap: {settings.SITE_URL}/sitemap.xml"]
    return HttpResponse('\n'.join(lines), content_type='text/plain')


def blocked_resume_media(request):
    raise Http404


urlpatterns = [
    path('admin/', admin.site.urls),
    path('favicon.ico', RedirectView.as_view(url='/static/portfolio/img/footer-photo.png', permanent=False)),
    path('sitemap.xml', sitemap, {'sitemaps': sitemaps}, name='sitemap'),
    path('robots.txt', robots_txt, name='robots_txt'),
    path('', include('portfolio.urls')),
]

if settings.DEBUG:
    resume_path = settings.RESUME_FILE.strip().strip('/')
    if resume_path:
        urlpatterns += [re_path(r'^' + re.escape(settings.MEDIA_URL.strip('/') + '/' + resume_path) + r'$', blocked_resume_media)]
    urlpatterns += static(settings.MEDIA_URL, document_root=settings.MEDIA_ROOT)
