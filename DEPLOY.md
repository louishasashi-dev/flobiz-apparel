# Deploy ke InfinityFree

Panduan ringkas. Jangan menulis kredensial database atau kunci enkripsi di dokumen ini.

## 1. Siapkan database
1. Buat database MySQL di panel InfinityFree. Catat hostname, nama database, username, dan password dari panel (jangan disimpan di repo).
2. Di Laragon, buka phpMyAdmin, pilih database `bajuu_pos`, lalu ekspor struktur dan data.
3. Impor hasil ekspor ke database hosting lewat phpMyAdmin panel InfinityFree.
4. Jalankan migrasi `database/migrations/*.sql` yang diperlukan sesuai urutan, bila belum termasuk dalam ekspor.

### Migrasi 007 di hosting
1. Impor `007a_wilayah_jabodetabek.sql`; aman dijalankan ulang.
2. Jalankan `007b_kolom_alamat.sql` sekali setelah 007a pada database lama.
3. Jangan jalankan 007b dua kali; rollback dulu bila perlu.
4. `007_rollback.sql` hanya untuk rollback, bukan instalasi normal.
5. Ubah tarif contoh di blok akhir 007a sesuai kebutuhan.
6. Izin `ongkir.manage` muncul dari tabel `role_permissions`; tidak perlu edit manual.
7. Ikutkan perubahan kode R1/R2: `application/models/Wilayah_model.php`, `application/models/Order_model.php`, `application/controllers/Checkout.php`, `application/controllers/Akun.php`, `application/config/autoload.php`, `application/config/routes.php`, `application/views/partials/form_alamat.php`, `application/views/checkout/index.php`, `application/views/akun/profil.php`, dan `assets/js/alamat.js`.


## 2. Konfigurasi server
1. **WAJIB:** buat `application/config/database.local.php` di server dari contoh `application/config/database.local.example.php`.
2. Isi `hostname`, `database`, `username`, dan `password` dari panel hosting. Tanpa file ini aplikasi memakai default Laragon dan gagal koneksi di hosting.
3. **WAJIB:** buat `application/config/secrets.php` di server dari `secrets.example.php`. Isi `encryption_key` dengan kunci acak 32 karakter hex.
4. Buat kunci acak dengan perintah: `php -r "echo bin2hex(random_bytes(32));"`. Jangan menulis kunci di repo atau dokumen ini.
5. Tanpa `secrets.php`, tautan rincian tidak dibuat, `/rincian/*` mengembalikan 404, dan pesan WhatsApp tidak memuat tautan rincian.
6. Pastikan domain produksi bukan localhost/IP privat, atau set `CI_ENV=production` bila hosting mendukung environment variable.
7. Pastikan folder berikut ada dan dapat ditulis: `uploads/`, `uploads/products/`, `application/cache/`, `application/cache/sessions/`, `application/logs/`.
8. Kunci mobile aktif secara bawaan: ponsel hanya bisa membuka `/rincian/{kode}/{token}`. Untuk mematikan, set environment `MOBILE_LOCK=0` atau ubah `mobile_lock` menjadi `FALSE` di `application/config/config.php`. Jangan mematikan `enable_hooks` tanpa alasan.

## 3. Paket siap unggah (Windows)
1. Jalankan `powershell -ExecutionPolicy Bypass -File .\buat-paket-deploy.ps1` dari root proyek.
2. Paket ada di `..\flobiz-deploy\htdocs`; unggah isi folder itu ke `htdocs` hosting lewat FTP.
3. Impor `..\flobiz-deploy\flobiz-export.sql` lewat phpMyAdmin hosting.
4. Isi `application/config/database.local.php` di hosting dengan kredensial dari panel.
5. `secrets.php` sudah dibuat acak di paket; jangan unggah versi lokal.

## 4. Unggah berkas
Unggah aplikasi lewat FTP/File Manager. Jangan unggah berkas/folder yang tidak diperlukan:
- `.git/`
- `.vscode/`
- `opencode.json`
- `AGENTS.md`
- `DEPLOY.md`
- `cek-*.md`
- `database/*.sql` bila database sudah diimpor dan migrasi sudah dijalankan
- berkas lokal `application/config/secrets.php` dan `application/config/database.local.php` dari komputer pengembang

Berkas konfigurasi server (`secrets.php`, `database.local.php`) dibuat langsung di hosting, bukan diunggah dari repo.

Kosongkan isi `application/logs/` sebelum unggah. Biarkan foldernya ada dan dapat ditulis.

## 5. Uji asap pascadeploy
- Buka beranda, katalog, login, daftar, keranjang, dan checkout.
- Login staf, lalu buka admin, POS, riwayat, laporan, opname, pelanggan, dan pengguna sesuai peran.
- Buat satu pesanan uji, buka tautan rincian publik, lalu hapus data uji.
- Pastikan `style.css` termuat dan halaman 404 tampil normal.
- Pastikan tidak ada error PHP di layar dan cek `application/logs`.

## 6. Batas InfinityFree
- 50.000 hit/hari.
- Ukuran berkas PHP, JS, dan HTML maksimal 1 MB per berkas.
- Ukuran `.htaccess` maksimal 10 kB.
- Gunakan Apache; aturan `.htaccess` tidak berlaku di Nginx.
