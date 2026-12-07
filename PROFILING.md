# Profiling Program

Contoh pengukuran waktu proses:
```php
$start = microtime(true);
// jalankan proses yang ingin diukur
$elapsed = microtime(true) - $start;
echo 'Waktu: ' . number_format($elapsed, 6) . ' detik';
```

## Rencana eksperimen
1. Siapkan data uji, misalnya 100, 1.000, dan 10.000 pesanan.
2. Ukur waktu query daftar antrean.
3. Jalankan setiap skenario beberapa kali.
4. Catat rata-rata dan kondisi mesin/server.
5. Bandingkan hasil sebelum dan sesudah indeks atau optimasi.

Jangan menyimpulkan program cepat/lambat dari satu kali pengukuran. Catat spesifikasi perangkat, jumlah data, dan metode pengukuran.
