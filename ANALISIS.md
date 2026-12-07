# Analisis Kebutuhan dan Skalabilitas

## Tujuan
Membantu petugas mencatat pesanan cetak, melihat antrean aktif, mengurutkan pekerjaan berdasarkan skor prioritas latihan, dan memantau status pengerjaan.

## Aktor
- Admin/petugas: mengelola data pesanan dan status pengerjaan.

## Kebutuhan fungsional
1. Sistem dapat menambah pesanan.
2. Sistem dapat menampilkan daftar antrean aktif.
3. Sistem dapat mengubah data pesanan.
4. Sistem dapat menghapus pesanan.
5. Sistem menghitung skor prioritas saat pesanan dibuat atau diperbarui.
6. Sistem mengurutkan antrean berdasarkan skor, lalu waktu pembuatan.
7. Sistem menampilkan ringkasan status pesanan.

## Kebutuhan nonfungsional
- Validasi input di sisi server.
- Query database menggunakan prepared statement.
- Output teks pengguna di-escape untuk mengurangi risiko XSS.
- Database memiliki indeks untuk kolom yang dipakai dalam pengurutan antrean.

## Analisis skalabilitas
Jika jumlah pesanan bertambah:
- Pertahankan indeks pada kolom status, prioritas, dan created_at.
- Gunakan pagination pada daftar antrean.
- Hindari query berulang di dalam loop.
- Pertimbangkan pemisahan layanan aplikasi dan database ketika beban meningkat.
- Ukur waktu respons dengan data uji bertahap sebelum menyimpulkan bottleneck.

## Batasan
Ini aplikasi latihan satu peran sederhana, belum memiliki autentikasi, otorisasi multiuser, pagination, mekanisme aging, atau pencatatan histori status. Tambahkan fitur tersebut jika diminta oleh skenario dan waktu asesmen.
