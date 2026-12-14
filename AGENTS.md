# AGENTS.md â€” Bajuu POS / Flobiz Apparel

Panduan wajib untuk agen (opencode) yang bekerja di proyek ini. Baca seluruhnya sebelum mengubah apa pun.

## 1. Ringkasan proyek
Toko pakaian pria: storefront online, terminal kasir (POS), dan panel staf.
- Stack: CodeIgniter 3.1.13, PHP, MySQL/MariaDB (database `bajuu_pos`).
- Target PHP: **8.1** (lokal memakai Laragon). Boleh memakai sintaks modern sampai PHP 8.1; jangan memakai fitur PHP 8.2 ke atas.
- UI storefront: Bootstrap 5 (`application/views/layouts/*`). UI panel staf: Tailwind CDN (`application/views/obsidian/*`). CDN dibiarkan apa adanya; jangan menambah CDN baru.
- Bahasa: komentar kode, pesan UI, dan dokumentasi berbahasa Indonesia. Nama route berbahasa Indonesia (contoh: `admin/pesanan`, `cek-pesanan`).

## 2. Struktur penting
- `application/core/MY_Controller.php`: `MY_Controller` (publik), `Admin_Controller`, `Customer_Controller`
- `application/helpers/rbac_helper.php`: `require_staff()`, `require_permission()`, `has_permission()`, `staff_home()`
- `application/helpers/seblak_helper.php`: helper umum (`rupiah`, `status_label`, `size_list`, dll.; nama file warisan proyek lain, jangan diganti tanpa izin)
- `application/models/Order_model.php`: inti bisnis (buat pesanan, stok, status, poin)
- `application/views/obsidian/*`: shell panel staf (sidebar, navbar)
- `database/bajuu_pos.sql`: skema + seed
- `database/migrations/NNN_nama.sql`: perubahan DB baru (lihat bagian 5)

## 3. Folder terlarang
- `system/` (core CodeIgniter): **jangan diubah sama sekali**.
- `uploads/`: **jangan diubah, dihapus, atau di-commit isinya**.

## 4. Peran dan akses
- Peran staf: `admin`, `manager`, `kasir`, `gudang`. Pelanggan (member) memakai role `customer`.
- Hak disimpan di tabel `role_permissions`. Admin selalu lolos semua izin.
- Akses **wajib ditegakkan di server** lewat permission, bukan hanya dengan menyembunyikan menu.
- Jangan meng-hardcode role di controller, kecuali nilai khusus `admin.only`.
- `pengguna.manage` hanya untuk admin. Akun admin aktif terakhir tidak boleh dinonaktifkan.

## 5. Aturan kerja
**Cara bekerja**
1. Sebelum mengubah banyak file, tulis rencana singkat (file yang disentuh dan langkahnya), lalu lanjut mengerjakan.
2. Jangan menjalankan `git commit`, `git push`, atau perintah git yang mengubah riwayat. Cukup ubah file.
3. Bila menemukan masalah di luar cakupan tugas: **jangan diperbaiki**. Laporkan, lalu tanya pengguna dulu.
4. Refactor hanya boleh di file yang memang sedang diubah untuk tugas ini, tidak boleh mengubah perilaku, dan harus disebut di laporan.

**Kode**
- Indentasi TAB. Ikuti pola yang sudah ada: `json()`, `only_post()`, flashdata, `form_validation`.
- CSRF aktif; semua POST/AJAX harus menyertakan token.
- Query memakai query builder atau binding. Operasi stok dan uang dilakukan dalam transaksi DB (`FOR UPDATE`).
- Jangan menambah library/dependency baru tanpa izin pengguna.

**Database**
- Setiap perubahan DB ditulis sebagai migrasi idempoten di `database/migrations/NNN_nama.sql` (aman dijalankan ulang) **dan** seed di `database/bajuu_pos.sql` ikut diperbarui.

**Keamanan dan data**
- Dilarang menulis password, `encryption_key` asli, atau data pelanggan asli ke kode, README, atau commit.
- `cek.php` dan kotak "Akun Demo" sudah dihapus. Akun demo hanya ada di database pengembangan; kredensialnya tidak boleh ditulis di repo.
- `encryption_key` disimpan di `application/config/secrets.php` (diabaikan git); sediakan contoh di `secrets.example.php`.

## 6. Aturan desain (wajib)
- **Dilarang mengubah desain** (warna, layout, tipografi, ikon, komponen visual) tanpa persetujuan eksplisit pengguna. Perubahan fungsional memakai komponen dan gaya yang sudah ada.
- **`border-radius` 0 untuk semua elemen** via aturan global di `assets/css/style.css`: `*, *::before, *::after { border-radius: 0 !important; }`. Kartu, tombol, input, badge, avatar, modal, dropdown, tooltip, alert/flash, thumbnail, progres, tab, kotak pencarian, tombol WhatsApp melayang, dan badge keranjang ikut aturan ini. Pengecualian `.keep-round` disediakan tetapi tidak dipakai.
- **Logo tanpa elemen di belakangnya** di navbar, sidebar, storefront, login, dan daftar: pakai `assets/img/logo/flobiz-logo-all.png` sebagai `<img>` polos. Dilarang `background`, `border`, `box-shadow`, `border-radius`, atau kotak pembungkus berwarna pada logo.
- **Setiap navbar di setiap panel menampilkan logo** (`assets/img/logo/flobiz-logo-all.png`). Logo sidebar staf menuju `staff_home()` dan diberi label peran uppercase 8-9px di bawahnya.
- **Sidebar tiap panel berbeda**, sesuai alur kerja dan hak akses panel itu. Menu tetap disaring `has_permission()`:
  - Admin: Overview, Pesanan, Produk, Kategori, Kasir, Opname, Laporan, Promo, Riwayat, Akses.
  - Manajer: sama seperti Admin tanpa Akses.
  - Kasir: Kasir, Riwayat.
  - Gudang: Opname, Produk, Kategori.
  - Akun Pelanggan: Profil, Pesanan Saya, Rewards, Ganti Password.

## 7. Pengujian
- Lingkungan lokal: Laragon (PHP 8.1 + MySQL). Gunakan `php` dan `mysql` dari Laragon; jika tidak ada di PATH, laporkan sebagai "tidak diuji".
- Jalankan `php -l` pada setiap file PHP yang diubah atau dibuat.
- Uji manual per peran bila memungkinkan.
- **Jangan menulis "lulus" untuk hal yang tidak benar-benar dijalankan.**

## 8. Format laporan (akhir setiap tugas, Markdown)
1. **Ringkasan** (3-5 kalimat)
2. **File diubah/dibuat** (path + satu baris isi perubahan)
3. **Keputusan atau penyimpangan** dari prompt, beserta alasannya
4. **Hasil verifikasi** (`php -l` per file; tiap kasus uji: lulus / gagal / tidak diuji + alasan)
5. **Risiko dan sisa pekerjaan**
6. **Temuan di luar cakupan** (jangan diperbaiki; tanyakan dulu)
7. **Penjelasan alur sistem setelah perubahan ini**: bagaimana website bekerja, cara pelanggan memesan, cara admin bekerja, dan cara panel lain (manajer, kasir, gudang) bekerja, khususnya bagian yang terdampak perubahan.

## 9. Alur sistem (acuan, kondisi saat ini)
- **Pelanggan:** katalog `/produk` (bisa dicari) â†’ keranjang (session, kunci `idproduk_UKURAN`; qty dibatasi stok per ukuran; pilih item via checkbox â†’ `checkout_keys` â†’ POST `keranjang/pilih`) â†’ `/checkout` memakai item terpilih bila ada seleksi, semua item bila akses langsung, sebagai tamu atau member â†’ `Order_model::create` (stok per ukuran dikurangi, status `menunggu_konfirmasi`, diskon pertama member 20% maks. Rp50.000; item terpilih saja dihapus dari keranjang, item lain tetap tersimpan). Halaman `checkout/sukses` hanya untuk pembuat pesanan, pemilik akun, atau staf berizin `pesanan.manage`; tamu dan pelanggan tidak bisa membuka halaman staf, tamu juga tidak bisa membuka `/akun/*`. Pesanan dipantau lewat `/cek-pesanan` (kode + nomor HP; 8 kegagalan per IP dalam 15 menit memblokir percobaan berikutnya) atau `/akun/pesanan` milik sendiri; poin member tersedia di `/rewards`. Manager/admin memproses `menunggu_konfirmasi â†’ diproses â†’ siap_diambil â†’ selesai`; `batal` mengembalikan stok, dan poin member diberikan saat `selesai`.
- **Status pesanan:** `menunggu_konfirmasi â†’ diproses â†’ siap_diambil â†’ selesai`; `batal` mengembalikan stok. Poin member diberikan saat `selesai`.
- **Rincian publik:** halaman `checkout/sukses` mengarahkan "Simpan / Cetak Rincian Pesanan" ke `/rincian/{kode}/{token}`. Halaman rincian mandiri (tanpa topbar, sidebar, footer, tombol WhatsApp melayang, atau tautan navigasi), baca-saja, tidak menampilkan HP/alamat. Token memakai HMAC-SHA256(kode, `encryption_key`) 16 hex; mengganti `encryption_key` saat hardening membuat tautan lama tidak berlaku.
- **Kunci mobile:** saklar `mobile_lock` (config) dan `MOBILE_LOCK=0` (environment). Bila aktif, hook ponsel memblokir semua halaman selain `/rincian/{kode}/{token}` dan `/mobile-lock`; tablet dan desktop tidak diblokir.
- **Konfirmasi WhatsApp:** admin/manager mengirim dari detail pesanan, bukan pelanggan. Teks tiap status memuat nama, kode, total, dan tautan rincian; `siap_diambil` delivery menyebut COD, `selesai` member menyebut poin, `batal` menyebut stok dikembalikan.
- **Retur:**
 refund dana mengembalikan stok dan menarik poin `min(floor(amount / site_points_per), points_awarded, saldo poin)`; tukar ukuran tidak mengubah uang/poin. Riwayat Retur tampil baca-saja di detail admin/manager, detail pesanan member, dan cek pesanan tamu; daftar admin/Riwayat menampilkan penanda "Ada retur". Laporan memakai tanggal `returns.created_at`, mengurangi pendapatan hanya refund dana, dan mengurangi HPP dengan HPP barang refund.
- **Kasir (POS):** `/pos` â†’ keranjang â†’ cari member opsional (validasi server) â†’ checkout memakai `Order_model::create`. `instore` langsung `selesai` + poin member; `pickup`/`delivery` tetap `menunggu_konfirmasi`.
- **Admin (Akses & Wewenang):** `/pengguna` â†’ tambah staf, edit staf, reset password, aktif/nonaktif, dan matriks izin; hanya `pengguna.manage`. Tidak ada hapus akun; peran dan status dibaca ulang dari DB tiap request.
- **Gudang:** login di `/login` â†’ mendarat `/opname` â†’ isi stok fisik per ukuran â†’ simpan draft atau finalisasi adjust; nama auditor di `stock_audits` diambil dari session `staff_name`, bukan input form. Gudang bisa membuka `/admin/produk` dan `/admin/kategori`, tetapi tidak bisa membuka `/laporan`, `/admin`, `/admin/pesanan`, `/pos`, `/riwayat`, `/pelanggan`, atau `/pengguna`.
- **Panel staf:** login di `/login`; role dibaca ulang dari DB di setiap request; halaman pertama ditentukan `staff_home()`.

## 10. Keputusan bisnis yang sudah disepakati
- Pesanan POS (sudah dibayar di toko) langsung berstatus `selesai` dan poin member langsung diberikan.
- `pengguna.manage` hanya untuk admin; admin aktif terakhir tidak boleh dinonaktifkan.
- Pembayaran hanya `kasir` (tunai/bayar di kasir). QRIS dihapus total karena tidak ada merchant QRIS asli; pesanan lama ber-`qris` tetap ditampilkan lewat label untuk arsip.

## 10.1. Alamat dan wilayah
- Sumber data wilayah: dataset Kemendagri No 300.2.2-2138 Tahun 2025, repo cahyadsn/wilayah `db/wilayah.sql`, tabel `wilayah(kode,nama)`. Jangan menulis data wilayah dari ingatan.
- Tabel: `wilayah_provinsi(kode PK,nama)`, `wilayah_kota(kode PK,provinsi_kode FK,nama,ongkir DEFAULT 0,is_active DEFAULT 1)`, `wilayah_kecamatan(kode PK,kota_kode FK,nama,ongkir NULL,is_active DEFAULT 1)`.
- Cakupan: Jakarta, Kota/Kab Bogor, Depok, Kota/Kab Bekasi, Kota/Kab Tangerang, Tangerang Selatan. Kepulauan Seribu tidak termasuk.
- Tarif: per kota/kabupaten (`wilayah_kota.ongkir`); override per kecamatan (`wilayah_kecamatan.ongkir` NULL=ikut kota). Luar Jabodetabek tetap via `store_settings.ongkir_luar_jabodetabek`.
- Kolom alamat terstruktur `users`/`orders`: `address_province`, `address_city`, `address_district`, `address_region_code` (NULL saat migrasi; `address` lama tetap alamat jalan/detail).
- Izin baru: `ongkir.manage` (admin 1, manager 1, kasir 0, gudang 0, customer 0).
- Arsitektur wilayah: dipilih Opsi A (kode wilayah sebagai rujukan). Opsi B denormalisasi ditolak karena rawan inkonsistensi nama/kode.
- SQL wilayah harus idempoten dan aman untuk hosting InfinityFree/MariaDB: tanpa VIEW, LOCK TABLES, DELIMITER, PREPARE, prosedur/trigger; kolasi `utf8mb4_unicode_ci`; semua pernyataan diakhiri `;`; file < 300 KB.
- R2 form alamat bersama: `application/views/partials/form_alamat.php` + `assets/js/alamat.js`; mode `jabodetabek` memakai dropdown provinsi/kota/kecamatan, mode `luar` memakai input teks. Checkout tamu/member dan profil memakai partial yang sama.
- Server menghitung ulang ongkir dan nama wilayah; `delivery_fee` kiriman klien diabaikan. Nama kota mode luar dicocokkan setelah membuang prefiks `Kota Administrasi`/`Kota`/`Kabupaten`; kota Jabodetabek ditolak.
- Member dengan alamat lama tanpa kode wilayah wajib memilih ulang wilayah; JS mengisi dropdown dari JSON `[data-wilayah-json]`.
- R2b: `flobiz-production` sebelumnya masih view lama (textarea), sedangkan kode R2 ada di `bajuu-flobiz-ui`. Perbaikan: samakan 9 berkas R2 ke produksi + route `/akun/profil` menjadi alias `akun`. Uji HTML tamu/member/profil wajib memeriksa radio, tiga select, JSON 183 kecamatan, `alamat.js`, dan satu textarea alamat.

## 11. Status tahap (opencode: centang di akhir tiap tahap yang selesai)
- [x] 1 Manajer
- [x] 2 Kasir
- [x] 3 Admin
- [x] 4 Gudang
- [x] 5 Pelanggan
- [x] 6a Sidebar+logo
- [x] 6b Kartu radius 0
- [x] 7a SKU otomatis + kategori aman
- [x] 7b Hapus QRIS + Laporan lebih jelas
- [x] 7c Slug kategori lama
- [x] 8a HPP + refund bersih + label COD
- [x] 8b Retur di Laporan + poin refund
- [x] 8c Checkout member: data akun
- [x] 8d Keranjang: checkout barang yang dipilih
- [x] 8e Perbaikan uji manual: checkout keranjang, header, retur lintas panel
- [x] 8f Rincian publik + konfirmasi WhatsApp admin per status
- [x] 9 Hardening production
- [x] 10 Radius 0 semua elemen
- [x] 11 Kesiapan hosting
- [x] 12 Halaman rincian mandiri tanpa navigasi
- [x] 13 Kunci mobile + rincian tetap terbuka
- [x] 14 Paket siap unggah (InfinityFree)
- [x] R1 Data wilayah, tarif, dan kolom alamat
- [x] R2 Form alamat berjenjang + ongkir server
- [x] R2b Sinkron form wilayah ke app produksi
- [ ] R3
- [ ] R4

## 12. Efisiensi (batas permintaan model gratis)
- Hemat jumlah LANGKAH: gabungkan beberapa edit dalam satu perubahan per file, baca file sekali (jangan berulang), jalankan perintah gabungan.
- Uji dalam SATU skrip sekali jalan; jangan menjalankan ulang skrip uji tahap lama untuk perubahan kecil. Cukup `php -l` + uji area yang disentuh.
- Jangan menjelajah proyek di luar file yang disebut di prompt. Jangan membuat laporan panjang; ikuti format ringkas.
- Bila mendekati limit, hentikan di titik aman dan tulis daftar "selesai / belum" di laporan.

## 13. Aturan Keselamatan Perubahan (WAJIB)

Latar belakang insiden: `Pos.php` diubah dari `CI_Controller` menjadi `Admin_Controller` tanpa diminta. `Admin_Controller` punya `$permission = 'admin.only'` (`application/core/MY_Controller.php`), sehingga kasir dan staf non-admin ditolak 403 di `/pos`. Perubahan ini tidak dilaporkan sebagai risiko akses.

Aturan:
1. **Lingkup.** Kerjakan hanya yang diminta. Dilarang refactor, ganti nama, memindahkan logika, atau merapikan kode di luar permintaan. Jika menemukan hal yang perlu diperbaiki di luar lingkup, laporkan sebagai temuan, jangan ubah.
2. **Area terlarang tanpa izin eksplisit dari pengguna:** class induk controller (`extends`), `MY_Controller.php`, `Admin_Controller`, `rbac_helper.php`, tabel role/permission, config session/cookie/routes untuk login, `autoload.php`. Perubahan di area ini hanya boleh setelah rencana dilaporkan dan disetujui.
3. **Sebelum mengubah controller**, baca constructor dan properti kelas induknya (terutama `$permission`), lalu laporkan efeknya pada akses tiap peran.
4. **Peta akses (jangan diubah tanpa izin):**
   - `Admin_Controller`: `$permission` default `'admin.only'` (hanya admin).
   - Controller yang boleh diakses non-admin harus meng-override: `protected $permission = '<izin>';` Contoh: `Pos` = `'kasir.access'`.
   - Member/publik memakai `MY_Controller` biasa, bukan `Admin_Controller`.
5. **Tes akses wajib.** Setiap perubahan yang menyentuh akses, login, session, atau permission wajib dites per peran: admin, kasir, member, tamu. Tulis hasil tes di laporan. Jika tidak bisa dites, nyatakan "TIDAK DIUJI".
6. **Batas ukuran perubahan.** Sebelum melapor, jalankan `git diff --stat`. Jika sebuah file berubah jauh lebih besar dari yang diminta, hentikan dan laporkan, jangan lanjut.
7. **Skema DB tidak diubah** kecuali diminta. Komentar yang sudah ada tidak dihapus atau dipersingkat.
8. **Verifikasi wajib:** `php -l` untuk setiap PHP yang diubah (Laragon PHP 8.1.10), `node --check` untuk JS.
9. **Format laporan akhir, selalu tiga bagian terpisah:**
   a. Dikerjakan (sesuai permintaan), dengan `file:baris`.
   b. Perubahan di luar permintaan (jika ada). Idealnya kosong.
   c. Tidak diuji / risiko.
   Dilarang menulis "sudah diperbaiki" tanpa bukti. Pisahkan fakta dari dugaan.
10. **Dilarang menambah dependensi, library, atau file baru** tanpa diminta.

11. **SQL migration harus kompatibel MySQL dan MariaDB.** Dilarang `ADD COLUMN IF NOT EXISTS`, `CREATE INDEX IF NOT EXISTS`, `DROP INDEX IF EXISTS`, `DELIMITER`, dan stored procedure. Gunakan `information_schema` + prepared statement untuk cek kolom/indeks, dan `INSERT IGNORE` untuk data awal. Server lokal adalah MySQL (Laragon).
12. **Keputusan arsitektur (final):** `Pos.php` memakai versi lama (`CI_Controller`, `shopping_cart`, `require_permission('kasir.access')`) + patch kecil. Rewrite di commit WIP `880e606` (`Admin_Controller`, session cart) **DIBATALKAN**. POS hanya melayani instore dan pickup. Delivery hanya lewat checkout web. Jangan mengembalikan atau menggabungkan rewrite itu tanpa izin eksplisit.

13. **Dilarang menulis ke database lokal pengguna saat pengujian:** tidak membuat, mengubah, atau menghapus akun, password/hash, pesanan, atau data asli lainnya. Jika perlu data uji, gunakan database terpisah (mis. `bajuu_pos_test`) atau minta pengguna menjalankan SQL-nya dan laporkan langkahnya. Perubahan skema hanya lewat migration yang pengguna jalankan sendiri; jika sudah terlanjur menjalankannya, laporkan di bagian c.

14. **Uji halaman wajib:** setelah mengubah controller, model, atau view, buka semua halaman dan export terdampak lewat HTTP dengan login di DB uji. `php -l` dan uji logika terpisah TIDAK cukup. Sertakan tabel hasil per halaman; yang tidak dibuka tulis "TIDAK DIUJI".

15. **SQL:** pada query JOIN atau subquery, semua kolom wajib memakai alias tabel, termasuk di jalur fallback.

16. **Perubahan lintas halaman (rumus atau definisi dipakai di lebih dari 3 file):** buat daftar titik dulu, kerjakan bertahap, uji tiap tahap. Bila prompt terlalu besar, usulkan pemecahan sebelum mengubah kode.

17. **Encoding:** file disimpan UTF-8 tanpa BOM. Dilarang menulis file lewat `Out-File` atau `Set-Content` tanpa encoding. Bila `git diff --stat` menampilkan "Bin" untuk file teks, hentikan dan laporkan.

18. **Migration baru:** sebutkan di laporan urutan jalannya di hosting (database dulu, baru kode).
