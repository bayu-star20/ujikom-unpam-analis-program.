# Template Proyek UJIKOM UNPAM — Sistem Antrian Layanan Cetak

Proyek latihan untuk Skema Okupasi Analis Program LSP Universitas Pamulang. Template ini dibuat sebagai bahan belajar dan demonstrasi, **bukan bocoran atau soal resmi UJIKOM**. Instruksi DIT aktual tetap mengikuti skenario dari asesor.

## Teknologi
- PHP 8.0+ (PDO)
- MySQL 5.7+ / MariaDB
- HTML, CSS, Bootstrap CDN
- XAMPP atau server PHP lokal

## Fitur
- Dashboard ringkasan pesanan
- CRUD pesanan (tambah, lihat, ubah, hapus)
- Perhitungan skor prioritas latihan berdasarkan volume, urgensi, dan deadline
- Pengurutan antrean berdasarkan skor tertinggi, lalu waktu pembuatan terlama
- Perubahan status pesanan
- Prepared statements dan validasi input
- Contoh unit test dan integration test sederhana

> Catatan algoritma: rumus skor pada proyek ini adalah contoh latihan. Bukan rumus resmi UNPAM dan belum menerapkan mekanisme aging. Nilai volume dinormalisasi dengan batas 100 unit; urgensi menggunakan skala 1–3; kedekatan deadline dibatasi pada rentang 0–30 hari.

## Instalasi di XAMPP
1. Ekstrak folder `ujikom-unpam-analis-program` ke `C:\xampp\htdocs\`.
2. Jalankan Apache dan MySQL dari XAMPP Control Panel.
3. Buka `http://localhost/phpmyadmin`.
4. Import file `database/schema.sql`.
5. Periksa konfigurasi pada `config/database.php` (default XAMPP: host `127.0.0.1`, user `root`, password kosong).
6. Buka `http://localhost/ujikom-unpam-analis-program/public/`.

## Instalasi via terminal
```bash
mysql -u root -p < database/schema.sql
php -S localhost:8000 -t public
```
Jika menggunakan server PHP bawaan, ubah `BASE_URL` bila diperlukan pada `config/config.php`. Pastikan MySQL berjalan.

## Struktur folder
```text
config/       konfigurasi dan koneksi database
database/     skema SQL dan data contoh
public/       halaman web dan aset CSS
src/          fungsi bisnis dan validasi
tests/        contoh unit test dan integration test
docs/         analisis kebutuhan, pengujian, dan pemetaan kompetensi
```

## Alur penggunaan
1. Buka dashboard.
2. Pilih **Tambah Pesanan** dan isi data.
3. Sistem menghitung skor prioritas saat data disimpan.
4. Buka **Daftar Antrean** untuk melihat urutan.
5. Ubah status menjadi Diproses atau Selesai.
6. Uji fungsi melalui skrip di folder `tests`.

## Menjalankan pengujian
Dari root proyek:
```bash
php tests/unit_test.php
```
Integration test membutuhkan database yang sudah dibuat:
```bash
php tests/integration_test.php
```
Integration test akan membuat data uji, memeriksa penyimpanan dan pembacaan, lalu menghapus data uji tersebut.

## Pemetaan 10 unit kompetensi dalam materi Pra Asesmen
| No. | Unit kompetensi pada materi | Bukti latihan di proyek |
|---|---|---|
| 1 | Menganalisis Skalabilitas Perangkat Lunak | `docs/ANALISIS.md` |
| 2 | Menggunakan SQL | `database/schema.sql`, query CRUD |
| 3 | Menerapkan Akses Basis Data | `config/database.php`, `src/PesananRepository.php` |
| 4 | Membuat Dokumen Kode Program | README dan komentar kode |
| 5 | Mengimplementasikan Algoritma Pemrograman | `src/PriorityCalculator.php` |
| 6 | Melakukan Debugging | `docs/DEBUGGING.md` |
| 7 | Melakukan Profiling Program | `docs/PROFILING.md` |
| 8 | Menerapkan Code Review | `docs/CODE_REVIEW.md` |
| 9 | Melaksanakan Pengujian Unit Program | `tests/unit_test.php` |
| 10 | Melaksanakan Pengujian Integrasi Program | `tests/integration_test.php` |

## Catatan sebelum diunggah ke Git
- Jangan unggah password database produksi, token, atau data pribadi.
- Sesuaikan identitas, dokumentasi, dan kebutuhan proyek sendiri.
- Jangan mengklaim semua unit kompetensi sudah dikuasai hanya karena file tersedia; tunjukkan proses dan hasilnya saat asesmen.
