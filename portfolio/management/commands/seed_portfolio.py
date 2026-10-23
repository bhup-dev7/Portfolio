import os

from django.contrib.auth import get_user_model
from django.core.management.base import BaseCommand

from portfolio.models import Certificate, Education, Experience, Project, Research, Skill


class Command(BaseCommand):
    help = 'Seed the portfolio with verified owner data.'

    def handle(self, *args, **options):
        skills = {
            'programming': ['Python', 'JavaScript', 'HTML', 'CSS', 'SQL'],
            'frameworks': ['Django', 'Flask', 'REST APIs'],
            'data': ['Pandas', 'NumPy', 'SQL', 'SQLite', 'Data Analysis', 'Data Visualization'],
            'health': ['Health Informatics', 'Digital Health', 'Healthcare Information Systems', 'HL7', 'FHIR', 'ICD-10', 'Health Data Management', 'Clinical Data', 'Digital Health Home Care'],
            'tools': ['Git', 'GitHub', 'VS Code', 'Linux (Basic)'],
        }
        for category, names in skills.items():
            for order, name in enumerate(names):
                Skill.objects.get_or_create(name=name, category=category, defaults={'sort_order': order})

        education = [
            {'degree': 'BSc Health Informatics', 'institution': 'Kathmandu University School of Engineering', 'location': 'Dhulikhel', 'status': '5th Semester (current)', 'sort_order': 1},
            {'degree': 'PCL General Medicine / Health Assistant', 'institution': 'Nepalgunj Technical College', 'location': 'Nepalgunj, Banke', 'sort_order': 2},
        ]
        for item in education:
            Education.objects.get_or_create(degree=item['degree'], institution=item['institution'], defaults=item)

        projects = [
            ('Chronic Disease Management System', 'Patient information management, chronic disease monitoring, health records, follow-up management, health data tracking, decision support.'),
            ('SurakshaNet - Digital Health Home Care Platform', 'Digital health, home healthcare, patient support, remote service access, health information management, patient/caregiver/provider communication.'),
            ('Outbreak Disease Prediction System', 'Disease surveillance, epidemiological data analysis, data visualization, predictive analytics, machine learning, outbreak monitoring, public health decision support.'),
        ]
        for order, (title, description) in enumerate(projects):
            slug = title.lower().replace(' - ', '-').replace(' ', '-')
            Project.objects.get_or_create(title=title, slug=slug, defaults={'description': description, 'role': 'Student project', 'health_concepts': description, 'sort_order': order, 'featured': True})

        experience = [
            {
                'organization': 'Bheri Hospital, Nepalgunj (Ministry of Health & Population, Government of Nepal)',
                'position': 'Clinical Field Practice Trainee (OJT) - General Medicine',
                'location': 'Nepalgunj, Banke, Nepal',
                'start_date': 'Aug 2022 (2079 B.S.)',
                'end_date': 'Dec 2022 (2079 B.S.)',
                'experience_type': Experience.CLINICAL,
                'summary': 'Completed a 4-month On-the-Job Training clinical field practice in General Medicine at Bheri Hospital as part of the Proficiency Certificate in Health Science.',
                'responsibilities': 'Assisted clinical staff with patient assessment, vitals, and ward routines under supervision\nObserved and supported diagnostic and treatment workflows across hospital departments\nMaintained patient records and documentation in line with hospital protocol',
                'tools_used': 'Clinical documentation, Patient record-keeping',
                'sort_order': 1,
            },
            {
                'organization': 'Primary Health Care Centre, Baijanath Rural Municipality',
                'position': 'Comprehensive Community Field Practice Trainee',
                'location': 'Bankatawa-05, Banke, Nepal',
                'start_date': 'Jun 2022 (2079 B.S.)',
                'end_date': 'Aug 2022 (2079 B.S.)',
                'experience_type': Experience.CLINICAL,
                'summary': 'Completed a 2-month Comprehensive Community Field Practice as part of the Diploma in General Medicine, working directly on community-level primary health care delivery.',
                'responsibilities': 'Supported community-level health service delivery at a rural primary health care centre\nGained direct exposure to community health workflows and rural healthcare access\nPracticed patient interaction and basic health service support under supervision',
                'tools_used': 'Community health outreach, Basic clinical support',
                'sort_order': 2,
            },
        ]
        for item in experience:
            Experience.objects.get_or_create(organization=item['organization'], position=item['position'], defaults=item)

        certificates = [
            {
                'title': 'IFIP 9.4 Conference on the Implications of Information and Digital Technologies for Development - Volunteer',
                'issuer': 'IFIP Working Group 9.4, hosted at Kathmandu University',
                'date': 'May 2026',
                'category': Certificate.PROFESSIONAL,
                'relevance': 'Volunteered at an international academic conference on ICT and digital technologies for development, hosted at Kathmandu University, gaining direct exposure to global research in digital health and information systems for development.',
                'sort_order': 1,
            },
        ]
        for item in certificates:
            Certificate.objects.get_or_create(title=item['title'], issuer=item['issuer'], defaults=item)

        research = [
            {
                'title': "From Paper to EHR: Nepal's Digital Health Transition",
                'category': Research.DIGITAL_HEALTH,
                'status': Research.ONGOING,
                'description': "Examining Nepal's shift from paper-based medical records to Electronic Health Records (EHR) and the systemic factors shaping this digital health transition.",
                'outcome': 'Ongoing - findings to be published on completion.',
                'sort_order': 1,
            },
            {
                'title': 'Assessment of Interoperability Readiness of EMR Systems in Nepalese Healthcare Facilities',
                'category': Research.HIS,
                'status': Research.ONGOING,
                'description': 'Assessing how ready Electronic Medical Record (EMR) systems in Nepalese healthcare facilities are for interoperability with other health information systems.',
                'outcome': 'Ongoing - findings to be published on completion.',
                'sort_order': 2,
            },
            {
                'title': 'EMR Adoption by Healthcare Professionals',
                'category': Research.HIS,
                'status': Research.ONGOING,
                'description': 'Studying the factors that influence adoption of Electronic Medical Record systems among healthcare professionals in Nepal.',
                'outcome': 'Ongoing - findings to be published on completion.',
                'sort_order': 3,
            },
        ]
        for item in research:
            Research.objects.get_or_create(title=item['title'], defaults=item)

        username = os.environ.get('DJANGO_SUPERUSER_USERNAME')
        password = os.environ.get('DJANGO_SUPERUSER_PASSWORD')
        if username and password and not get_user_model().objects.filter(username=username).exists():
            get_user_model().objects.create_superuser(username=username, password=password)
        self.stdout.write(self.style.SUCCESS('Portfolio seed complete.'))
