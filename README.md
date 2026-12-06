# Bajuu POS - Toko Pakaian Pria (CodeIgniter 3.1.13)

Storefront online (katalog, keranjang, checkout, akun member, rewards, lacak pesanan), terminal kasir (POS), laporan, opname stok, retur, promo/pelanggan, dan manajemen pengguna berbasis peran.

## Instalasi (XAMPP / Laragon)
1. Salin folder ke `htdocs/bajuu`.
2. Jalankan Apache dan MySQL (MariaDB), pastikan `mod_rewrite` aktif.
3. phpMyAdmin > Import > `database/bajuu_pos.sql` (membuat database `bajuu_pos`; butuh MariaDB 10.0.2+, bawaan XAMPP).
4. Cek `application/config/database.php` (bawaan: root, tanpa password, `bajuu_pos`).
5. **WAJIB:** salin `application/config/secrets.example.php` menjadi `application/config/secrets.php`, lalu isi `encryption_key` acak 32 karakter hex. Buat kunci dengan `php -r "echo bin2hex(random_bytes(32));"`. File `secrets.php` tidak dilacak git. Tanpa kunci, tautan rincian tidak dibuat, `/rincian/*` mengembalikan 404, dan pesan WhatsApp tanpa tautan rincian.
6. Folder `uploads/products` dan `application/cache/sessions` harus dapat ditulis.
7. Buka `http://localhost/bajuu/`.

## Akun staf
Akun demo tetap ada di database untuk pengembangan lokal, tetapi kredensialnya tidak ditulis di repo. Ganti password lewat `/staff/password`; admin dapat mereset password staf di `/pengguna`.

## Akses
- Staf login di `/login`; halaman pertama mengikuti `staff_home()` sesuai izin.
- Izin `dashboard.view` dan `pesanan.manage`: admin dan manager. Izin `produk.manage`: admin, manager, gudang.
- Panel `/admin` memakai permission, bukan cek role: dashboard `dashboard.view`, pesanan `pesanan.manage`, produk/kategori `produk.manage`.
- `/pengguna` hanya untuk admin (`pengguna.manage`); izin ini tidak dapat diberikan ke peran lain.
- Semua staf mengganti password lewat `/staff/password`; `/admin/password` mengarah ke halaman yang sama.
- Jalankan migrasi setelah import database: `mysql -uroot bajuu_pos -e "source database/migrations/001_rbac_manajer.sql"` (aman dijalankan ulang).
- Jalankan migrasi 002 sekali setelah import database: `mysql -uroot bajuu_pos -e "source database/migrations/002_gudang_tanpa_laporan.sql"` (menghapus akses laporan gudang; aman dijalankan ulang).
- Jalankan migrasi 003 setelah import database: `mysql -uroot bajuu_pos -e "source database/migrations/003_sku_otomatis.sql"` (mengisi SKU kosong dengan `PRD-<id>`; aman dijalankan ulang).
- Jalankan migrasi 004 setelah import database: `mysql -uroot bajuu_pos -e "source database/migrations/004_slug_kategori.sql"` (mengisi slug kategori kosong dari nama; bentrok diberi akhiran `-<id>`; aman dijalankan ulang).
- Jalankan migrasi 005 setelah import database: `mysql -uroot bajuu_pos -e "source database/migrations/005_produk_hpp.sql"` (menambah izin `produk.hpp` untuk admin/manager; aman dijalankan ulang).
- Jalankan migrasi 006 setelah import database: `mysql -uroot bajuu_pos -e "source database/migrations/006_retur_poin.sql"` (menambah kolom `returns.points_reversed` untuk poin yang ditarik saat refund; aman dijalankan ulang).
- Jalankan migrasi 007a setelah import database: `mysql -uroot bajuu_pos -e "source database/migrations/007a_wilayah_jabodetabek.sql"` (tabel wilayah Jabodetabek, tarif contoh, setting ongkir luar Jabodetabek, izin `ongkir.manage`; aman dijalankan ulang).
- Jalankan migrasi 007b sekali setelah 007a pada database yang sudah ada: `mysql -uroot bajuu_pos -e "source database/migrations/007b_kolom_alamat.sql"` (menambah kolom alamat terstruktur di `users` dan `orders`; kolom `address` lama tetap dipakai). Jangan jalankan 007b dua kali kecuali tabel target masih bersih/rollback.
- `database/migrations/007_rollback.sql` hanya untuk rollback bila perlu; bukan bagian instalasi normal.
- Izin tiap peran diatur admin di menu Akses.
- Login tidak lagi meminta kas awal shift.

### Migrasi 007 di hosting
1. Impor `007a_wilayah_jabodetabek.sql`; aman dijalankan ulang.
2. Jalankan `007b_kolom_alamat.sql` sekali setelah 007a pada database lama.
3. Jangan jalankan 007b dua kali; rollback dulu bila perlu.
4. `007_rollback.sql` hanya untuk rollback, bukan instalasi normal.
5. Ubah tarif contoh di blok akhir 007a sesuai kebutuhan.
6. Unggah perubahan kode R1/R2 sesuai daftar di `DEPLOY.md`; izin `ongkir.manage` muncul dari tabel `role_permissions`.

## Kunci mobile
Hanya halaman rincian pesanan (/rincian/{kode}/{token}) yang terbuka di ponsel. Halaman lain menampilkan pemberitahuan. Saklar ada di application/config/config.php sebagai mobile_lock; matikan dengan variabel lingkungan MOBILE_LOCK=0 atau ubah nilainya menjadi FALSE. Fitur ini memakai hook, jadi enable_hooks harus tetap TRUE.

## Lingkungan
`index.php` memilih environment otomatis: host `localhost`, `127.0.0.1`, atau IP privat (`10.x`, `192.168.x`, `172.16-31.x`) menjadi `development`; host lain menjadi `production`. Variabel `CI_ENV` menimpa pilihan otomatis. Di production, error tidak tampil di layar dan dicatat ke `application/logs`.

## Sebelum online
- **WAJIB:** buat `application/config/secrets.php` dan `application/config/database.local.php` langsung di server; jangan commit keduanya.
- Buat kunci acak dengan `php -r "echo bin2hex(random_bytes(32));"`.
- Kosongkan isi `application/logs/` sebelum unggah; biarkan foldernya ada dan dapat ditulis.
- Pastikan host produksi bukan localhost/IP privat agar environment otomatis `production`, atau set `CI_ENV=production`.
- Root `.htaccess` menolak akses langsung ke `application/`, `system/`, `database/`, serta berkas `.md`, `.sql`, `.json`, `.lock`, dan `.example.php`; `uploads/.htaccess` menolak eksekusi PHP.
- Pembayaran hanya `kasir` (tunai/bayar di kasir). QRIS dihapus karena tidak ada merchant QRIS asli; pesanan lama ber-`qris` tetap tampil lewat label arsip.
"# flobiz-apparel" 
