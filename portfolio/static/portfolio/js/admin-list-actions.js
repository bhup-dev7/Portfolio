document.addEventListener('DOMContentLoaded', () => {
  const deleteButton = document.getElementById('delete-selected-admin-rows');
  const form = document.getElementById('changelist-form');
  const actionSelect = form?.querySelector('select[name="action"]');
  const deleteAction = Array.from(actionSelect?.options ?? []).find(
    (option) => option.value === 'delete_selected',
  );

  if (!deleteButton || !form || !actionSelect || !deleteAction) {
    deleteButton?.remove();
    return;
  }

  const saveButton = form.querySelector('.paginator input[name="_save"]');
  if (saveButton) {
    saveButton.before(deleteButton, document.createTextNode(' '));
  }

  deleteButton.hidden = false;
  deleteButton.addEventListener('click', () => {
    actionSelect.value = 'delete_selected';
  });
});
