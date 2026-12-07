{{-- Script bersama untuk halaman pengunjung bergaya landing (navbar, animasi, suka, email footer). --}}
<script>
    document.documentElement.classList.add('js');
    (function () {
        var els = document.querySelectorAll('.landing .reveal');
        if (!('IntersectionObserver' in window)) {
            els.forEach(function (el) { el.classList.add('show'); });
        } else {
            var io = new IntersectionObserver(function (entries) {
                entries.forEach(function (en) {
                    if (en.isIntersecting) { en.target.classList.add('show'); io.unobserve(en.target); }
                });
            }, { threshold: 0.12 });
            els.forEach(function (el) { io.observe(el); });
        }

        var nav = document.getElementById('navLanding');
        var toggle = document.getElementById('navToggle');
        if (nav && toggle) {
            var onScroll = function () { nav.classList.toggle('scrolled', window.scrollY > 40); };
            window.addEventListener('scroll', onScroll, { passive: true });
            onScroll();
            toggle.addEventListener('click', function () {
                var buka = nav.classList.toggle('buka');
                toggle.setAttribute('aria-expanded', buka ? 'true' : 'false');
            });
            document.addEventListener('click', function (e) {
                if (!nav.contains(e.target)) { nav.classList.remove('buka'); toggle.setAttribute('aria-expanded', 'false'); }
            });
        }

        document.querySelectorAll('.btn-suka').forEach(function (b) {
            b.addEventListener('click', function () { b.classList.toggle('suka'); });
        });

        var form = document.getElementById('formEmail');
        if (form) form.addEventListener('submit', function (e) {
            e.preventDefault();
            var btn = form.querySelector('button');
            btn.textContent = 'Terkirim ✓';
            form.reset();
            setTimeout(function () { btn.textContent = 'Kirim'; }, 2500);
        });
    })();
</script>
