import getpass

from django.contrib.auth import get_user_model
from django.contrib.auth.password_validation import validate_password
from django.core.exceptions import ValidationError
from django.core.management.base import BaseCommand, CommandError
from django.db import DatabaseError


class Command(BaseCommand):
    help = "Reset the password of an existing Django superuser."

    def add_arguments(self, parser):
        parser.add_argument(
            "--username",
            required=True,
            help="Username of the existing account to update.",
        )

    def handle(self, *args, **options):
        username = options["username"]
        if not username or not username.strip():
            raise CommandError("A non-empty username must be provided.")

        user_model = get_user_model()
        try:
            user = user_model._default_manager.get(username=username)
        except user_model.DoesNotExist as exc:
            raise CommandError(f'No account exists with username "{username}".') from exc
        except DatabaseError as exc:
            raise CommandError("The database could not be accessed; no changes were made.") from exc

        if not (user.is_staff and user.is_superuser):
            raise CommandError("The selected account is not an eligible superuser; no changes were made.")

        try:
            password = getpass.getpass("New password: ")
            password_confirmation = getpass.getpass("Confirm new password: ")
        except (EOFError, KeyboardInterrupt) as exc:
            raise CommandError("Password entry was cancelled; no changes were made.") from exc

        if password != password_confirmation:
            raise CommandError("The passwords did not match; no changes were made.")

        try:
            validate_password(password, user=user)
        except ValidationError as exc:
            messages = "; ".join(str(message) for message in exc.messages)
            raise CommandError(f"Password validation failed: {messages}") from exc

        user.set_password(password)
        try:
            user.save(update_fields=("password",))
        except DatabaseError as exc:
            raise CommandError("The password could not be saved; no changes were made.") from exc

        self.stdout.write(self.style.SUCCESS("The selected superuser password was updated."))
