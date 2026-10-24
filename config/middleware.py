from urllib.parse import urlsplit

from django.conf import settings
from django.http import HttpResponsePermanentRedirect


class CanonicalHostMiddleware:
    """Keep production traffic on the configured primary hostname."""

    def __init__(self, get_response):
        self.get_response = get_response
        site = urlsplit(settings.SITE_URL)
        self.canonical_host = (site.hostname or '').lower()
        self.canonical_scheme = site.scheme or 'https'
        self.redirect_hosts = {
            'www.bhupendraneupane.info.np',
            'portfolio-8tcr.onrender.com',
        }

    def __call__(self, request):
        host = request.META.get('HTTP_HOST', '').split(':', 1)[0].lower()
        if not settings.DEBUG and host in self.redirect_hosts and host != self.canonical_host:
            target = f'{self.canonical_scheme}://{self.canonical_host}{request.get_full_path()}'
            return HttpResponsePermanentRedirect(target)
        return self.get_response(request)
