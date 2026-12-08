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

  // ==========================================
  // TOAST NOTIFICATION - PROJECTS STUDIO
  // ==========================================

  document.querySelectorAll('[data-toast]').forEach(function (toast) {
    var duration = 5000;
    var timer;

    function closeToast() {
      if (!toast.isConnected) return;

      clearTimeout(timer);

      toast.classList.add('toast-hide');

      setTimeout(function () {
        toast.remove();
      }, 300);
    }

    // Tutup otomatis setelah 5 detik
    timer = setTimeout(closeToast, duration);

    // Tombol close
    var closeButton = toast.querySelector('.toast-close');

    if (closeButton) {
      closeButton.addEventListener('click', closeToast);
    }
  });
});
