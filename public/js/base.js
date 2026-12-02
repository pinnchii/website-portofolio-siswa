/* base.js — milik MAIN */
document.addEventListener('DOMContentLoaded', function () {
  // Toggle menu (navbar publik & sidebar panel)
  document.querySelectorAll('[data-toggle]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var targets = btn.getAttribute('data-toggle').split(',');
      var open = false;
      targets.forEach(function (sel) {
        var el = document.querySelector(sel.trim());
        if (el) open = el.classList.toggle('open');
      });
      btn.setAttribute('aria-expanded', open);
    });
  });

  // Konfirmasi sebelum hapus
  document.querySelectorAll('form[data-confirm]').forEach(function (f) {
    f.addEventListener('submit', function (e) {
      if (!confirm(f.getAttribute('data-confirm'))) e.preventDefault();
    });
  });

  // Preview gambar sebelum upload
  document.querySelectorAll('input[type=file][data-preview]').forEach(function (input) {
    input.addEventListener('change', function () {
      var img = document.querySelector(input.getAttribute('data-preview'));
      if (img && input.files[0]) { img.src = URL.createObjectURL(input.files[0]); img.hidden = false; }
    });
  });
});
