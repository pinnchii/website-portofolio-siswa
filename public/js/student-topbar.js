
document.addEventListener('DOMContentLoaded', function () {
    // =========================
    // SEARCH HEADER
    // =========================
    const searchToggle = document.getElementById('searchToggle');
    const searchForm = document.getElementById('searchForm');
    const searchInput = searchForm?.querySelector('input[name="search"]');

    if (searchToggle && searchForm) {
        searchToggle.addEventListener('click', function () {
            const isOpen = searchForm.classList.toggle('show');

            searchToggle.setAttribute('aria-expanded', String(isOpen));

            if (isOpen && searchInput) {
                searchInput.focus();
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                searchForm.classList.remove('show');
                searchToggle.setAttribute('aria-expanded', 'false');
            }
        });
    }

    // =========================
    // NOTIFIKASI HEADER
    // =========================
    const toggle = document.getElementById('notificationToggle');
    const popup = document.getElementById('notificationPopup');
    const wrapper = document.querySelector('.notification-wrapper');

    if (!toggle || !popup || !wrapper) return;

    const tabs = popup.querySelectorAll('.notification-tab');
    const items = popup.querySelectorAll('.notification-item');
    const count = popup.querySelector('#notificationCount');
    const dot = document.getElementById('notificationDot');
    const markAll = popup.querySelector('#markAllRead');
    const empty = popup.querySelector('#notificationEmpty');

    // Kunci penyimpanan status notifikasi
    const storageKey = 'projects-studio-notification-read-v1';

    // Ambil status notifikasi yang sudah dibaca
    function getReadNotifications() {
        try {
            const saved = localStorage.getItem(storageKey);
            return saved ? JSON.parse(saved) : [];
        } catch (error) {
            return [];
        }
    }

    // Simpan status notifikasi yang sudah dibaca
    function saveReadNotifications(readNotifications) {
        try {
            localStorage.setItem(
                storageKey,
                JSON.stringify(readNotifications)
            );
        } catch (error) {
            console.warn('Status notifikasi gagal disimpan.', error);
        }
    }

    // Identitas setiap notifikasi
    function getNotificationId(item, index) {
        return item.dataset.id || item.dataset.category || String(index);
    }

    // Terapkan tampilan notifikasi sudah dibaca
    function markAsRead(item) {
        if (!item) return;

        item.classList.remove('unread');

        const label = item.querySelector('.notification-new');
        if (label) label.remove();

        const button = item.querySelector('.notification-more');
        if (button) button.style.display = 'none';
    }

    // Pulihkan status notifikasi saat halaman dibuka
    const readNotifications = getReadNotifications();

    items.forEach(function (item, index) {
        const notificationId = getNotificationId(item, index);

        if (readNotifications.includes(notificationId)) {
            markAsRead(item);
        }
    });

    // Buka dan tutup popup
    toggle.addEventListener('click', function (event) {
        event.stopPropagation();

        const isOpen = popup.classList.toggle('show');
        toggle.setAttribute('aria-expanded', String(isOpen));
    });

    // Tutup saat klik di luar popup
    document.addEventListener('click', function (event) {
        if (!wrapper.contains(event.target)) {
            popup.classList.remove('show');
            toggle.setAttribute('aria-expanded', 'false');
        }
    });

    // Tutup dengan Escape
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            popup.classList.remove('show');
            toggle.setAttribute('aria-expanded', 'false');
        }
    });

    // Hitung notifikasi belum dibaca
    function updateUnreadCount() {
    const unread = popup.querySelectorAll('.notification-item.unread').length;
    const hasUnread = unread > 0;

    if (count) {
        count.textContent = unread + ' Baru';
        count.hidden = !hasUnread;
    }

    if (dot) {
        dot.style.display = hasUnread ? 'block' : 'none';
        dot.hidden = !hasUnread;
    }
}

    // Filter kategori
    tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            tabs.forEach(function (item) {
                item.classList.remove('active');
            });

            tab.classList.add('active');

            const filter = tab.dataset.filter;
            let visibleCount = 0;

            items.forEach(function (item) {
                const match =
                    filter === 'all' || item.dataset.category === filter;

                item.style.display = match ? 'flex' : 'none';

                if (match) visibleCount++;
            });

            if (empty) {
                empty.hidden = visibleCount !== 0;
            }
        });
    });

    // Tandai satu notifikasi sudah dibaca
    popup.querySelectorAll('.notification-more').forEach(function (button) {
        button.addEventListener('click', function () {
            const item = button.closest('.notification-item');

            if (!item) return;

            const index = Array.from(items).indexOf(item);
            const notificationId = getNotificationId(item, index);

            const savedNotifications = getReadNotifications();

            if (!savedNotifications.includes(notificationId)) {
                savedNotifications.push(notificationId);
            }

            saveReadNotifications(savedNotifications);

            markAsRead(item);
            updateUnreadCount();
        });
    });

    // Tandai semua notifikasi sudah dibaca
    if (markAll) {
        markAll.addEventListener('click', function () {
            const savedNotifications = getReadNotifications();

            items.forEach(function (item, index) {
                const notificationId = getNotificationId(item, index);

                if (!savedNotifications.includes(notificationId)) {
                    savedNotifications.push(notificationId);
                }

                markAsRead(item);
            });

            saveReadNotifications(savedNotifications);
            updateUnreadCount();
        });
    }

    // Perbarui jumlah notifikasi saat halaman dibuka
    updateUnreadCount();
});
