import logging

from django import forms
from django.conf import settings
from django.core.mail import send_mail

from .models import ContactMessage, ResumeAccess

logger = logging.getLogger(__name__)


class ContactForm(forms.Form):
    name = forms.CharField(max_length=120)
    email = forms.EmailField()
    subject = forms.CharField(max_length=200)
    message = forms.CharField(widget=forms.Textarea)
    website = forms.CharField(required=False, widget=forms.HiddenInput)

    def send_notification(self, contact_message):
        try:
            send_mail(
                subject=f'Portfolio contact: {contact_message.subject}',
                message=f'From: {contact_message.name} <{contact_message.email}>\n\n{contact_message.message}',
                from_email=settings.DEFAULT_FROM_EMAIL,
                recipient_list=['bhupendra9864@gmail.com'],
                fail_silently=False,
            )
        except Exception:
            logger.exception('Contact notification email failed for message %s.', contact_message.pk)


class ResumeAccessForm(forms.ModelForm):
    authorization = forms.BooleanField(label='I confirm this request is for a professional purpose and will keep the resume confidential.')

    class Meta:
        model = ResumeAccess
        fields = ('full_name', 'organization', 'role', 'reason', 'contact_number', 'email', 'organization_website')
        labels = {'full_name': 'Full Name', 'organization': 'Organization / Company Name', 'role': 'Job Position / Role', 'reason': 'Reason for Download Resume', 'contact_number': 'Contact Number', 'email': 'Email Address', 'organization_website': 'Organization Website (optional)'}
        widgets = {'reason': forms.TextInput()}
