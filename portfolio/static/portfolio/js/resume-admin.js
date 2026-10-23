(function () {
  'use strict';

  function setupEditor(textarea) {
    var toolbar = document.createElement('div');
    toolbar.className = 'resume-editor-toolbar';
    toolbar.innerHTML = '<button type="button" data-command="bold"><strong>B</strong></button><button type="button" data-command="hiliteColor" data-value="#fff2a8">Highlight</button>';
    var editor = document.createElement('div');
    editor.className = 'resume-editor-surface';
    editor.contentEditable = 'true';
    editor.innerHTML = textarea.value || '';
    textarea.style.display = 'none';
    textarea.parentNode.insertBefore(toolbar, textarea);
    textarea.parentNode.insertBefore(editor, textarea);
    toolbar.addEventListener('click', function (event) {
      var button = event.target.closest('button');
      if (!button) return;
      event.preventDefault();
      editor.focus();
      document.execCommand(button.dataset.command, false, button.dataset.value || null);
      textarea.value = editor.innerHTML;
    });
    editor.addEventListener('input', function () { textarea.value = editor.innerHTML; });
    textarea.form.addEventListener('submit', function () { textarea.value = editor.innerHTML; });
  }

  document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('textarea.resume-rich-text').forEach(setupEditor);
  });
}());
