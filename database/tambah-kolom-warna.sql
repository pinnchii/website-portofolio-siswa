-- Menambah kolom warna tema pada kategori (dipakai form Tambah/Edit Kategori).
-- Jalankan sekali di phpMyAdmin > database db_portofolio_siswa_rpl > tab SQL.
ALTER TABLE `tb_kategori` ADD COLUMN `warna` VARCHAR(7) NULL DEFAULT NULL AFTER `icon`;
