# websiteportokarya_5 — Panduan

Kode ini dibuat dari **laporan analisis kebutuhan** dan **db_portofolio_siswa_rpl.sql** milik Kelompok 5.
Nama tabel/kolom persis seperti di SQL (`tb_siswa`, `id_proyek`, dst.), jadi **tidak ada migration** — database tetap dari file SQL.

## 1. Pasang (sekali saja)

Butuh: PHP 8.2+, Composer, MySQL/MariaDB (XAMPP), Git.

Buat foldernya sendiri, lalu pasang Laravel langsung di dalamnya (Git Bash / Terminal):

```bash
mkdir KELOMPOK_WEBPORTO
cd KELOMPOK_WEBPORTO
composer create-project laravel/laravel websiteportokarya_5     # Laravel 11 atau 12
cd websiteportokarya_5
```

Lalu **extract isi zip ini ke dalam folder `websiteportokarya_5`** (bukan ke folder baru). Saat Windows bertanya, pilih **Replace / Timpa**. Hanya 4 file bawaan Laravel yang tertimpa:
`bootstrap/app.php`, `config/auth.php`, `routes/web.php`, `app/Providers/AppServiceProvider.php`.

Terakhir: `cp .env.example .env`, lalu isi `.env` sesuai `.env.example.tambahan`.

1. Buat database `db_portofolio_siswa_rpl` di phpMyAdmin, lalu **Import** `database/db_portofolio_siswa_rpl.sql`.
2. `php artisan key:generate`
3. `php artisan portofolio:hash-passwords`  ← **wajib**. Password contoh di SQL masih teks biasa, perintah ini meng-hash-nya.
4. `php artisan serve` → buka http://127.0.0.1:8000

Jangan jalankan `php artisan migrate` (tabel sudah ada dari SQL).

## 2. Akun contoh

| Role | Halaman | Login |
|---|---|---|
| Siswa | /siswa/login | `aura@sekolah.sch.id` / `siswa123` (juga surya@, syafira@, vincent@, dinda@) |
| Admin | /admin/login | `admin` / `admin123` |
| Pengunjung | / | tanpa login |

## 3. Pembagian file (supaya tidak bentrok)

| Pemilik | File |
|---|---|
| **main** (backend inti — tidak diubah role lain) | `app/Models`, `app/Support`, `app/Providers`, `app/Console`, `bootstrap/app.php`, `config/auth.php`, `routes/web.php`, `public/css/base.css`, `public/css/panel.css`, `public/js/base.js`, `public/img`, `resources/views/partials`, `resources/views/vendor`, `database/` |
| **pengunjung** | `routes/pengunjung.php`, `app/Http/Controllers/Pengunjung`, `resources/views/pengunjung`, `public/css/pengunjung.css` |
| **siswa** | `routes/siswa.php`, `app/Http/Controllers/Siswa`, `resources/views/siswa` |
| **admin** | `routes/admin.php`, `app/Http/Controllers/Admin`, `resources/views/admin` |

`routes/web.php` otomatis memuat file route role yang ada, jadi tiap branch hanya menambah file baru miliknya sendiri.

## 4. Git

```bash
bash git-setup.sh        # di Git Bash, dari root project
```
Membuat branch `main`, `pengunjung`, `siswa`, `admin`. Lalu hubungkan ke GitHub:

```bash
git remote add origin https://github.com/<akun>/websiteportokarya_5.git
git push -u origin main pengunjung siswa admin
```

Jika tiap role memakai repo/akun GitHub berbeda, tambahkan satu remote per repo, contoh:
```bash
git remote add siswa-repo https://github.com/<akun-siswa>/websiteportokarya_5.git
git push siswa-repo siswa:main
```

Jalankan semua role di komputer sendiri: `git checkout -b gabungan main && git merge pengunjung siswa admin`.

## 5. Fitur

- **Pengunjung**: beranda, galeri + cari + filter kategori/teknologi + urut, detail karya (galeri gambar, teknologi, tautan), komentar, profil siswa, testimoni, pencatatan kunjungan (`tb_statistik_view` + `jumlah_view`).
- **Siswa**: login, dashboard (total karya/kunjungan/komentar), tambah/edit/hapus karya milik sendiri (sampul, galeri, teknologi, tautan), edit profil & ganti kata sandi.
- **Admin**: login, dashboard + grafik 7 hari, verifikasi karya (setujui/tolak + catatan), CRUD akun siswa, kategori, teknologi, moderasi komentar & testimoni.

## 6. Keputusan yang saya ambil (ubah jika tidak sesuai)

- Karya baru/diedit berstatus `pending` dan baru tampil publik setelah admin setujui.
- Komentar & testimoni langsung `tampil`, admin bisa menyembunyikan (sesuai default kolom `status` di SQL).
- Nomor HP dan email siswa tidak ditampilkan di halaman publik.
- Gambar disimpan di `public/uploads/...` (tanpa `storage:link`). Gambar contoh di SQL (`kasir-toko.jpg`, dst.) tidak ada filenya, jadi tampil placeholder.
- Warna & font ada di `:root` pada `public/css/base.css` — ubah di sana untuk menyamakan dengan Figma.
