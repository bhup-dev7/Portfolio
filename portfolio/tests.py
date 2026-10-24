from io import StringIO
from unittest.mock import patch

from django.contrib.auth import get_user_model
from django.core import management
from django.core.management.base import CommandError
from django.test import TestCase


class ResetAdminPasswordCommandTests(TestCase):
    def setUp(self):
        user_model = get_user_model()
        self.admin = user_model.objects.create_superuser(
            username="existing-admin",
            password="Original-admin-password-123!",
        )
        self.user = user_model.objects.create_user(
            username="ordinary-user",
            password="Original-user-password-123!",
        )

    @patch(
        "portfolio.management.commands.reset_admin_password.getpass.getpass",
        side_effect=["Replacement-admin-password-123!", "Replacement-admin-password-123!"],
    )
    def test_resets_only_the_selected_superuser_password(self, mocked_getpass):
        management.call_command(
            "reset_admin_password",
            username=self.admin.username,
            stdout=StringIO(),
        )

        self.admin.refresh_from_db()
        self.user.refresh_from_db()
        self.assertTrue(self.admin.check_password("Replacement-admin-password-123!"))
        self.assertFalse(self.admin.check_password("Original-admin-password-123!"))
        self.assertTrue(self.user.check_password("Original-user-password-123!"))
        self.assertEqual(mocked_getpass.call_count, 2)

    def test_rejects_nonexistent_username_without_prompting(self):
        with patch(
            "portfolio.management.commands.reset_admin_password.getpass.getpass"
        ) as mocked_getpass:
            with self.assertRaises(CommandError):
                management.call_command(
                    "reset_admin_password",
                    username="does-not-exist",
                    stdout=StringIO(),
                )

        mocked_getpass.assert_not_called()

    def test_rejects_ordinary_user_without_prompting_or_changing_it(self):
        original_hash = self.user.password
        with patch(
            "portfolio.management.commands.reset_admin_password.getpass.getpass"
        ) as mocked_getpass:
            with self.assertRaises(CommandError):
                management.call_command(
                    "reset_admin_password",
                    username=self.user.username,
                    stdout=StringIO(),
                )

        self.user.refresh_from_db()
        self.assertEqual(self.user.password, original_hash)
        mocked_getpass.assert_not_called()
