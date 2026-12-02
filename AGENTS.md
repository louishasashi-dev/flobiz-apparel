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

## 12. Efisiensi (batas permintaan model gratis)
- Hemat jumlah LANGKAH: gabungkan beberapa edit dalam satu perubahan per file, baca file sekali (jangan berulang), jalankan perintah gabungan.
- Uji dalam SATU skrip sekali jalan; jangan menjalankan ulang skrip uji tahap lama untuk perubahan kecil. Cukup `php -l` + uji area yang disentuh.
- Jangan menjelajah proyek di luar file yang disebut di prompt. Jangan membuat laporan panjang; ikuti format ringkas.
- Bila mendekati limit, hentikan di titik aman dan tulis daftar "selesai / belum" di laporan.
