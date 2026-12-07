# Panduan Debugging

## Contoh bug
Form mengirim field `jumlah`, tetapi kode PHP membaca `jumblah`. Akibatnya nilai yang diterima kosong.

## Langkah penanganan
1. Reproduksi masalah dengan mengirim form.
2. Periksa nama atribut `name` pada HTML.
3. Periksa nama indeks `$_POST` di PHP.
4. Cocokkan keduanya.
5. Perbaiki nama field.
6. Ulangi pengujian untuk memastikan masalah selesai.

## Prinsip
- Baca pesan error dan log.
- Periksa nilai variabel pada titik yang relevan.
- Ubah satu hal pada satu waktu.
- Buat pengujian ulang setelah perbaikan.
- Jangan menampilkan detail error database kepada pengguna pada lingkungan produksi.
