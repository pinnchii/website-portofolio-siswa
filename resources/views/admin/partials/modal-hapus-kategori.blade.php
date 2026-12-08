{{-- Modal konfirmasi hapus kategori. Dibuka lewat tombol [data-hapus-kategori] dengan atribut
     data-id, data-nama, data-jumlah. --}}
<div class="modal-latar" id="modalHapusKat" hidden>
    <form class="modal modal-kecil" method="POST" action="#" id="formHapusKat" role="alertdialog" aria-modal="true" aria-labelledby="hapusKatJudul">
        @csrf @method('DELETE')
        <div class="modal-badan satu">
            <span class="modal-ikon merah"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6M10 11v6M14 11v6"/></svg></span>
            <h3 id="hapusKatJudul">Hapus Kategori?</h3>
            <p>Apakah “<b id="hapusKatNama"></b>” akan dihapus secara permanen? Tindakan ini tidak dapat dibatalkan.</p>
            <div class="peringatan-merah" id="hapusKatNote" hidden>
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v5M12 16h.01"/></svg>
                <span id="hapusKatNoteTeks"></span>
            </div>
        </div>
        <div class="modal-kaki tengah">
            <button type="button" class="tombol-garis" data-tutup>Batal</button>
            <button type="submit" class="tombol-pink merah" id="hapusKatOk">Hapus Kategori</button>
        </div>
    </form>
</div>

<script>
(function () {
    var urlHapus = @json(route('admin.kategori.destroy', '__ID__'));
    var modal = document.getElementById('modalHapusKat');
    document.querySelectorAll('[data-hapus-kategori]').forEach(function (t) {
        t.addEventListener('click', function () {
            var jumlah = parseInt(t.dataset.jumlah, 10) || 0;
            document.getElementById('formHapusKat').action = urlHapus.replace('__ID__', t.dataset.id);
            document.getElementById('hapusKatNama').textContent = t.dataset.nama;
            var note = document.getElementById('hapusKatNote');
            note.hidden = jumlah === 0;
            document.getElementById('hapusKatNoteTeks').textContent = jumlah > 0
                ? 'Kategori ini memiliki ' + jumlah + ' karya. Pindahkan karyanya ke kategori lain terlebih dahulu.' : '';
            document.getElementById('hapusKatOk').disabled = jumlah > 0;
            if (window.bukaModalAdmin) window.bukaModalAdmin(modal);
        });
    });
})();
</script>
