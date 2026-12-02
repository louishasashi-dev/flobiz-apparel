# prompt-today.md — Prompt opencode (Flobiz / Bajuu POS)

Urutan WAJIB (satu sesi opencode per prompt, tempel laporannya ke Claude sebelum lanjut):

1. **8a (lanjutan)**: HPP di form produk, refund akurat, lock retur, label COD
2. **8b**: retur masuk Laporan + tarik poin
3. **8c**: checkout member (sesuai data akun / alamat akun)
4. **8d**: keranjang: checkout hanya barang yang dipilih

Alasan 8d dipisah dari 8c: keduanya menyentuh halaman checkout, tetapi 8d juga mengubah library keranjang dan alur pembuatan pesanan. Dipisah, tiap laporan lebih mudah diperiksa dan kalau limit habis di tengah jalan, kerugiannya lebih kecil.

Jangan jalankan dua prompt bersamaan (file checkout dan retur dipakai bersama). Kalau limit habis di tengah jalan, jalankan prompt yang sama lagi dengan tambahan: "Sesi sebelumnya terpotong. Periksa dulu mana yang sudah selesai/sebagian/belum, jangan menggandakan apa pun, lanjutkan sisanya."

---

## 0. File migrasi siap pakai

Salin ke folder `database/migrations/` (opencode diminta memakainya apa adanya).

### `005_produk_hpp.sql`
```sql
INSERT IGNORE INTO role_permissions (role, permission, allowed) VALUES
  ('admin',    'produk.hpp', 1),
  ('manager',  'produk.hpp', 1),
  ('kasir',    'produk.hpp', 0),
  ('gudang',   'produk.hpp', 0),
  ('customer', 'produk.hpp', 0);
```

### `006_retur_poin.sql`
```sql
SET @ada := (SELECT COUNT(*) FROM information_schema.COLUMNS
             WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'returns' AND COLUMN_NAME = 'points_reversed');
SET @sql := IF(@ada = 0,
  'ALTER TABLE returns ADD COLUMN points_reversed INT NOT NULL DEFAULT 0 AFTER amount',
  'SELECT 1');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;
```

---

## 1. Prompt 8a (lanjutan)

```
# TAHAP 8a — LANJUTAN (sesi sebelumnya terpotong limit)
Patuhi AGENTS.md. Sesi 8a sebelumnya terhenti di tengah jalan; sebagian perubahan mungkin sudah ada.

LANGKAH 0 (wajib dulu, jangan ubah apa pun): periksa file yang terkait butir 1-6 dan laporkan singkat tiap butir: selesai / sebagian / belum. Jangan menggandakan baris seed, kolom, izin, atau fungsi yang sudah ada. Lanjutkan HANYA yang belum atau sebagian.

Butir 8a:
1. Izin `produk.hpp` (admin=1, manager=1, kasir=0, gudang=0, customer=0): file `database/migrations/005_produk_hpp.sql` SUDAH disediakan pengguna, salin apa adanya ke folder migrasi bila belum ada. Tambahkan juga ke seed `bajuu_pos.sql`.
2. Form produk: isian HPP hanya tampil dan diproses bila `has_permission('produk.hpp')`; POST `cost` dari pengguna tanpa izin diabaikan; edit kosong = cost lama; tambah kosong = default 60%; petunjuk "HPP hanya memengaruhi transaksi baru". `order_items.cost` tetap disalin saat pesanan dibuat.
3. `Riwayat::proses_retur`: refund_dana = `net_item` (subtotal − orders.discount × subtotal / orders.items_total, jaga pembagian nol); per unit = net_item/qty; bila qty retur = sisa qty, `amount = net_item − refund sebelumnya` (tanpa selisih pembulatan). Samakan tampilan nominal di UI.
4. Di transaksi yang sama, kunci baris `order_items` (`FOR UPDATE`), hitung ulang `returned_qty` setelah lock, baru validasi; rollback bila gagal.
5. Label COD: `payment_method` tetap `kasir`; tampilan delivery = "COD (Bayar di tempat)", pickup/instore = "Bayar di kasir" (di `payment_label()`, checkout [label ikut tipe pengiriman], sukses, struk, detail admin, cek-pesanan); pesanan lama ber-qris tetap berlabel arsip.
6. README (catat migrasi 005), AGENTS.md (tambah dan centang 8a bila lulus).

Kriteria: admin/manager melihat dan bisa mengisi HPP, gudang tidak; POST `cost` dari gudang tidak mengubah cost; kosong saat tambah = 60%; ubah HPP tidak mengubah `order_items.cost` pesanan lama. Contoh kemeja (239.000, diskon 47.800): refund qty 1 = 191.200. Pesanan uji qty 3 dengan diskon: tiga refund qty 1 berurutan jumlahnya persis net_item; refund melebihi sisa ditolak; uji paralel dua retur bersamaan bila bisa (bila tidak, tulis "tidak diuji"). Label COD untuk delivery di semua halaman tsb, pickup tetap "Bayar di kasir". Matriks akses lama tidak berubah; `produk.hpp` ada di matriks Akses.

Uji dalam SATU skrip, laporan RINGKAS: tabel hasil lulus/gagal, jangan menempel keluaran mentah. Bagian 7 laporan maksimal 8 baris. Bersihkan data uji dan kembalikan stok.
```

---

## 2. Prompt 8b

```
# TAHAP 8b — Retur masuk Laporan + tarik poin
Patuhi AGENTS.md. 8a selesai (refund sudah berbasis nominal setelah diskon). File `database/migrations/006_retur_poin.sql` SUDAH disediakan pengguna: salin apa adanya bila belum ada, dan tambahkan kolom `points_reversed INT NOT NULL DEFAULT 0` (setelah `amount`) ke `CREATE TABLE returns` di `bajuu_pos.sql`.

1. Poin saat refund (`proses_retur`, tipe refund_dana, dalam transaksi yang sama): bila pesanan punya `user_id > 0` dan `points_awarded > 0`, tarik `x = min(floor(amount / site_points_per), orders.points_awarded, users.points)`; kurangi `users.points` (tidak pernah < 0) dan `orders.points_awarded`; simpan `x` di `returns.points_reversed`. Tamu/POS tanpa member: tanpa penarikan.
2. Laporan (`Laporan.php` + view), dari tabel `returns` (tipe refund_dana, status selesai, berdasarkan TANGGAL `returns.created_at` dalam rentang):
 - `refund` = SUM(amount); `hpp_kembali` = SUM(returns.qty × order_items.cost) lewat `order_item_id`.
 - Pendapatan = omzet kotor − diskon − refund. HPP = HPP penjualan − hpp_kembali. Laba kotor = pendapatan − HPP. Margin dari pendapatan.
 - Kartu yang sudah ada: tampilkan refund dan HPP barang kembali sebagai keterangan kecil (tanpa kartu baru); perbarui keterangan Laba Kotor: "Pendapatan = omzet kotor − diskon − refund".
 - Grafik tren: kurangi refund dan hpp_kembali pada hari retur; label seri "Pendapatan (setelah diskon & refund)"; nilai harian boleh negatif.
 - Tabel produk: tambah kolom "Refund" (per produk lewat `returns.product_id`); Laba = Penjualan − Diskon − HPP − Refund + HPP kembali; catatan rumus di bawah tabel.
 - Tukar ukuran tidak mengubah angka uang. Rumus lain dan "Total Transaksi" tidak diubah.
3. README + AGENTS.md: catat migrasi 006 dan alur keuangan; tambah dan centang 8b bila lulus.

Kriteria:
- Tanpa retur: semua angka Laporan identik dengan sebelum perubahan (bandingkan pada data uji yang sama).
- Pesanan uji member pertama (kemeja 239.000 + ongkir 15.000 − diskon 47.800): refund penuh qty 1 → refund 191.200; poin ditarik sesuai rumus (tunjukkan angka awal, x, akhir; `users.points` ≥ 0; `returns.points_reversed` = x). Laporan pada rentang yang mencakup keduanya: Omzet Kotor 254.000, Diskon 47.800, Refund 191.200, Pendapatan 15.000 (sisa ongkir), HPP 0, Laba Kotor 15.000; baris produk Laba = 0.
- Retur pada hari berbeda dari pesanan muncul di periode tanggal retur (uji rentang yang hanya memuat hari retur: pendapatan negatif, tanpa error).
- Refund sebagian pada pesanan qty 2: angka proporsional benar; poin ditarik kumulatif tanpa melebihi `points_awarded`.
- Tukar ukuran: tidak mengubah Laporan maupun poin. Pesanan tamu/POS tanpa member: refund jalan tanpa tarik poin.

Uji dalam SATU skrip, laporan RINGKAS (tabel lulus/gagal, tanpa keluaran mentah). Bagian 7 laporan WAJIB menjelaskan rumus tiap angka Laporan setelah retur (sumber tabel/kolom) dengan contoh pesanan uji, dan alur retur sampai refund, stok, poin, dan laporan (maks 12 baris). Bersihkan data uji dan kembalikan stok/poin.
```

---

## 3. Prompt 8c

```
# TAHAP 8c — Checkout member: data akun
Patuhi AGENTS.md. 8a/8b selesai. Rancangan sudah disetujui pengguna: hanya untuk member yang login; tamu tidak berubah; kolom Nama dan WhatsApp tetap di posisinya.

1. Bug: `Checkout::index` tidak mengirim `$data['me']` ke view, sehingga prefill di `checkout/index.php` tidak pernah bekerja dan banner "Punya akun?" tampil walau sudah login. Kirim `me` (ambil dari `session user_id` lewat user_model; NULL bila tidak ada/nonaktif = diperlakukan tamu).
2. UI member (pakai gaya radio/input yang sudah ada; wadah baru radius 0):
 - "Data pemesan": radio "Sesuai data akun" (default) / "Isi data lain". Akun: Nama dan WhatsApp terisi dari akun dan readonly. Lain: bisa diedit (kosongkan saat berpindah).
 - Alamat (hanya bila Dikirim): bila akun punya alamat → radio "Pakai alamat akun" (tampilkan alamat, readonly) / "Alamat lain" (textarea). Bila tidak punya → textarea langsung. Di mode textarea tampilkan centang opsional "Simpan sebagai alamat akun".
3. Server (`Checkout::proses`): untuk member login dengan pilihan "akun": nama/HP/alamat diambil dari DB, abaikan POST untuk ketiganya. Pilihan "lain": validasi seperti sekarang. Alamat tetap wajib untuk Dikirim. Bila centang simpan dan alamat terisi: perbarui `users.address` setelah pesanan berhasil dibuat. Tamu: alur lama. Jangan ubah `Order_model`, validasi lain, atau skema DB.
4. AGENTS.md: tambah dan centang 8c bila lulus.

Kriteria: tamu identik dengan sebelumnya, banner tampil; member login: banner tidak tampil, default "Sesuai data akun" terisi nama, HP, dan (bila Dikirim) alamat akun; POST dengan nama/HP palsu tetapi pilihan "akun" → pesanan tersimpan dengan nilai DB; pilihan "lain" → nilai yang diketik, alamat kosong pada Dikirim ditolak; akun tanpa alamat + Dikirim → textarea wajib, centang simpan memperbarui `users.address`, tanpa centang tidak berubah; poin dan diskon pesanan pertama tetap bekerja untuk member.

Uji dalam SATU skrip, laporan RINGKAS. Bagian 7 maks 8 baris (alur checkout tamu vs member). Bersihkan data uji dan kembalikan stok/poin.
```

---

## 4. Prompt 8d

```
# TAHAP 8d — Keranjang: checkout barang yang dipilih
Patuhi AGENTS.md. 8a-8c selesai. Masalah: tombol "Lanjut ke Checkout" selalu membawa SEMUA isi keranjang. Tujuan: pelanggan (tamu dan member) memilih item mana yang di-checkout; item yang tidak dipilih tetap di keranjang. POS (kasir) TIDAK berubah (tetap memproses seluruh keranjang POS).

1. `Shopping_cart::detail($only_keys = NULL)`: parameter opsional; hitung/bersihkan seperti sekarang atas seluruh keranjang (stok, produk nonaktif), lalu bila `$only_keys` diberikan, filter hasil ke kunci itu dan hitung ulang `total`. Tanpa parameter: perilaku lama persis (dipakai POS dan tempat lain).
2. Keranjang (`views/keranjang/index.php` + `Keranjang.php`): checkbox per item (default tercentang semua) dan "Pilih semua"; ringkasan (jumlah item, subtotal) ikut berubah sesuai pilihan; tombol "Lanjut ke Checkout" menjadi submit POST ke aksi baru (mis. `keranjang/pilih`, CSRF aktif) yang menyimpan kunci terpilih di session (`checkout_keys`) lalu redirect ke `checkout`; dinonaktifkan bila tidak ada yang dipilih (server juga menolak: kembali ke keranjang dengan pesan Indonesia). Tombol Perbarui/Hapus/Kosongkan tetap bekerja; centang yang sudah dipilih tidak hilang setelah Perbarui. Pakai komponen yang ada; wadah baru radius 0.
3. Checkout (`Checkout::index` dan `proses`): pakai `detail(session checkout_keys)` bila ada, abaikan kunci yang sudah tidak ada di keranjang; bila hasilnya kosong → redirect ke keranjang. Seleksi diambil dari SESSION (server), bukan dari form checkout, agar tidak bisa dimanipulasi. Tanpa seleksi di session (mis. akses langsung /checkout): perilaku lama (semua item). Ringkasan pesanan, diskon pesanan pertama, `Order_model::create` memakai total/item terpilih saja.
4. Setelah pesanan berhasil: hapus HANYA item yang dipesan dari keranjang (`remove` per kunci), hapus `checkout_keys`; item tidak terpilih tetap ada. Jangan memanggil `clear()` untuk alur online. Refresh halaman sukses tidak boleh membuat pesanan ganda.
5. Keranjang, checkout, dan POS: kasir/POS tidak terpengaruh (uji sekali). Tanpa perubahan skema DB. AGENTS.md: tambah dan centang 8d; perbarui alur belanja pelanggan.

Kriteria: tambah 3 item berbeda, pilih 2 → checkout hanya menampilkan 2 dengan subtotal benar; pesanan hanya berisi 2 item dan stok hanya dua produk itu yang berkurang; item ke-3 tetap di keranjang dengan qty sama; diskon pesanan pertama dihitung dari subtotal terpilih; tidak memilih apa pun → ditolak (UI dan server); POST checkout dengan kunci tambahan tidak menambah item; akses langsung /checkout tanpa seleksi → semua item (perilaku lama); tamu dan member keduanya berfungsi; alur POS kasir identik dengan sebelumnya.

Uji dalam SATU skrip, laporan RINGKAS. Bagian 7 maks 8 baris: alur pelanggan dari keranjang (memilih item) sampai pesanan dibuat dan sisa keranjang. Bersihkan data uji dan kembalikan stok/poin.
```
