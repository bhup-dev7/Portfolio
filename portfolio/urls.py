from django.urls import path

from . import views

urlpatterns = [
    path('', views.home, name='home'),
    path('about/', views.about, name='about'),
    path('skills/', views.skills, name='skills'),
    path('projects/', views.projects, name='projects'),
    path('projects/<slug:slug>/', views.project_detail, name='project_detail'),
    path('education/', views.education, name='education'),
    path('experience/', views.experience, name='experience'),
    path('research/', views.research, name='research'),
    path('certificates/', views.certificates, name='certificates'),
    path('resume/', views.resume, name='resume'),
    path('resume/preview/', views.resume_preview, name='resume_preview'),
    path('resume/view/<str:token>/', views.resume_viewer, name='resume_viewer'),
    path('resume/file/<str:token>/', views.resume_view, name='resume_file'),
    path('contact/', views.contact, name='contact'),
]
