document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('form').forEach(form => {
    if (form.querySelector('input[name="action"][value="delete"]')) return;
  });
});
