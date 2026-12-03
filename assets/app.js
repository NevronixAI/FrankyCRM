// Close the mobile menu when clicking outside it
document.addEventListener('click', function (e) {
  if (!document.body.classList.contains('nav-open')) return;
  if (e.target.closest('.sidebar') || e.target.closest('.menu-btn')) return;
  document.body.classList.remove('nav-open');
});

// Warn before leaving the page with an unsaved note
(function () {
  var dirty = false;
  document.querySelectorAll('.note-form textarea').forEach(function (t) {
    t.addEventListener('input', function () { dirty = t.value.trim() !== ''; });
    t.form.addEventListener('submit', function () { dirty = false; });
  });
  window.addEventListener('beforeunload', function (e) { if (dirty) { e.preventDefault(); e.returnValue = ''; } });
})();
