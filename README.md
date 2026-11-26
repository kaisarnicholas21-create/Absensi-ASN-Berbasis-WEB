# absensi-fix-lengkap

Fitur tambahan: ASN sekarang bisa melihat detail presensinya sendiri
(foto masuk/pulang + lokasi) dari halaman "Riwayat" miliknya. Sebelumnya
halaman detail (`absensi.detail`) hanya bisa diakses admin.

## Apa yang berubah

| File | Perubahan |
|---|---|
| `routes/web.php` | Tambah route baru `absensi.riwayat.detail` di dalam grup `auth` (bukan `admin`), supaya ASN biasa bisa mengaksesnya |
| `app/Http/Controllers/AbsensiController.php` | Tambah method `riwayatDetail()` — mengecek kepemilikan data (`$absensi->user_id === Auth::id()`) sebelum menampilkan, jadi ASN tidak bisa lihat foto ASN lain hanya dengan mengganti angka di URL |
| `resources/views/absensi/riwayat.blade.php` | Tambah kolom "Lihat →" yang mengarah ke halaman detail |
| `resources/views/absensi/detail.blade.php` | Tombol "kembali" di bawah kini menyesuaikan peran: admin → Dashboard, ASN → Riwayat (supaya ASN tidak diarahkan ke halaman admin yang tidak bisa diaksesnya) |

Route lama untuk admin (`absensi.detail`, di `/admin/absensi/{absensi}`)
**tidak diubah** — dashboard dan halaman detail ASN admin tetap jalan
seperti biasa.

## Cara pasang

1. Salin (timpa) 4 file di atas ke lokasi yang sama persis di project
   Laravel-mu, mengikuti struktur folder yang ada di dalam zip ini.
2. Tidak perlu migrasi database baru — fitur ini hanya menambah route,
   satu method controller, dan link di view.
3. Kalau server sedang jalan (`php artisan serve`), cukup refresh
   browser. Kalau ada cache route, jalankan:
   ```
   php artisan route:clear
   ```
4. Cek: login sebagai ASN biasa → buka halaman Riwayat → klik
   "Lihat →" di salah satu baris → foto & lokasi presensi hari itu
   seharusnya muncul.
5. Cek keamanannya: coba ganti angka ID di URL riwayat detail milik
   ASN lain (misal `/riwayat/2` padahal ASN yang login punya
   presensi dengan id lain) → harus muncul halaman 403 Forbidden,
   bukan foto ASN lain.

## Catatan

Kalau foto masih belum muncul sama sekali (bukan karena fitur ini,
tapi karena file gambarnya tidak ke-load), pastikan sudah menjalankan:
```
php artisan storage:link
```
di root project (ini masalah terpisah dari fitur di paket ini).
