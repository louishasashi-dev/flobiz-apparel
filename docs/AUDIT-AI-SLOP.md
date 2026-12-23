# Audit AI-Slop (Kode & UI) — Bajuu POS / Flobiz Apparel

Tanggal: 2026-12-21  
Mode: **Read-only** (tidak ada file aplikasi yang diubah)  
Acuan skill: `antislop-code` dan `antislop-ui`  
Batasan proyek: mengikuti [AGENTS.md](file:///C:/laragon/www/bajuu-flobiz-ui/AGENTS.md) (perubahan visual/desain hanya boleh dilakukan dengan persetujuan eksplisit pengguna; `system/` dan `uploads/` tidak disentuh).

---

## Ringkasan Eksekutif

- **Kode (`antislop-code`)**: Secara umum **bersih**. Komentar di `application/controllers/`, `application/models/`, `application/helpers/`, dan `assets/js/` didominasi komentar aturan bisnis yang relevan (mis. validasi domain email, pengecekan pagu anggaran, batasan `|` pada `form_validation` CI3). Tidak ditemukan komentar `TODO` kabur, `Step 1/2/3`, changelog (`// Added`, `// Fixed`), maupun end marker (`// end if`). Hanya ditemukan 2 separator dekoratif di CSS.
- **UI (`antislop-ui`)**: Ditemukan beberapa pola yang tergolong **AI-slop / default template**, terutama di [assets/css/style.css](file:///C:/laragon/www/bajuu-flobiz-ui/assets/css/style.css), [application/views/obsidian/head.php](file:///C:/laragon/www/bajuu-flobiz-ui/application/views/obsidian/head.php), dan beberapa view Tailwind (`backdrop-blur`, `radial-gradient` / `linear-gradient`, `Inter` sebagai font default, `animate-pulse`/loop `@keyframes pulse`, `rounded-md`/`rounded-lg` yang bertentangan dengan aturan `border-radius: 0`, serta elemen `<img>` tanpa atribut `width`/`height`).

---

## 1. Audit Kode (`antislop-code`)

### Temuan

| Kategori | File & Baris | Temuan | Rekomendasi |
|---|---|---|---|
| **Decorative Separators** | [assets/css/style.css](file:///C:/laragon/www/bajuu-flobiz-ui/assets/css/style.css#L203) | `/* ===== Shell toko ala terminal Flobiz ===== */` | Ganti menjadi komentar satu baris polos: `/* Shell toko Flobiz */` |
| **Decorative Separators** | [assets/css/style.css](file:///C:/laragon/www/bajuu-flobiz-ui/assets/css/style.css#L328) | `/* ===== Mobile usability (public/member) 360-430px ===== */` | Ganti menjadi komentar satu baris polos: `/* Mobile usability (public/member) 360-430px */` |

### Pemeriksaan yang Lulus (Bersih)
- Tidak ditemukan komentar `Step 1`, `Langkah 1`, `TODO`, `FIXME`, `HACK`, `NEW:`, `Added`, `Fixed`, `Updated`, `Removed`, `End of`, `end if`, atau `end foreach` di `application/` maupun `assets/`.
- Contoh komentar yang **harus dipertahankan** (menjelaskan aturan bisnis/constraint teknis):
  - `application/controllers/Auth.php:122` — alasan domain email ditentukan server.
  - `application/controllers/Belanja_bahan.php:76,166` — aturan pagu anggaran dan pengecualian agar tidak dihitung dobel.
  - `application/controllers/Penjualan.php:290` — batasan parser `|` pada `form_validation` CI3.

---

## 2. Audit UI & Visual (`antislop-ui`)

> Catatan penting: Belum ada file `DESIGN.md` / `design.md` di root proyek. Aturan desain yang mengikat saat ini ada di `AGENTS.md` bagian 6 (termasuk aturan `border-radius: 0` untuk semua elemen).

### A. Visual, Warna, & Efek

| Kategori (`antislop-ui`) | File & Baris | Temuan | Dampak / Catatan |
|---|---|---|---|
| **Excessive Glassmorphism (R-10)** | [auth/login.php](file:///C:/laragon/www/bajuu-flobiz-ui/application/views/auth/login.php#L39), [obsidian/shell_open.php](file:///C:/laragon/www/bajuu-flobiz-ui/application/views/obsidian/shell_open.php#L161), [opname/index.php](file:///C:/laragon/www/bajuu-flobiz-ui/application/views/opname/index.php#L198), [pos/bayar.php](file:///C:/laragon/www/bajuu-flobiz-ui/application/views/pos/bayar.php#L7), [pos/index.php](file:///C:/laragon/www/bajuu-flobiz-ui/application/views/pos/index.php#L97), [style.css](file:///C:/laragon/www/bajuu-flobiz-ui/assets/css/style.css#L82) (juga L160, L220) | `backdrop-blur` / `backdrop-filter: blur(8px)` dipakai di terlalu banyak permukaan sekaligus (navbar, bottom nav, modal, kartu login, sticky header, badge SKU). | Melebihi batas dosis (maks. 1–2 elemen). Jadikan permukaan utama solid dan sisakan blur hanya sebagai aksen bila perlu (mis. overlay modal). |
| **Gradients & Radial Orbs (R-01)** | [style.css](file:///C:/laragon/www/bajuu-flobiz-ui/assets/css/style.css#L23) (dan L33, L37, L77, L88, L93-94, L101, L108, L132, L143-144, L148, L268), [rincian.php](file:///C:/laragon/www/bajuu-flobiz-ui/application/views/pesanan/rincian.php#L16), [mobile_lock.php](file:///C:/laragon/www/bajuu-flobiz-ui/application/views/mobile_lock.php#L24) | Banyak `radial-gradient` merah di latar belakang dan `linear-gradient` emas-merah pada teks (`.gold-grad`), tombol, promo, member card, dan `.section-title::before`. | Terasa seragam/generik. Sebaiknya dibatasi hanya pada 1–2 titik hierarki penting, bukan latar belakang setiap halaman/hero. |
| **Glow & Excessive Shadows (R-12, R-13)** | [style.css](file:///C:/laragon/www/bajuu-flobiz-ui/assets/css/style.css#L40) (dan L49, L101, L109, L115, L144, L155, L214, L230, L286) | Banyak `box-shadow` besar dan efek glow merah (`rgba(229,37,42,...)`) pada hover, fokus, card, promo, tombol WA, dan nav aktif. | Saat semua elemen diberi bayangan/glow, hierarki elevasi hilang. |
| **Generic AI Typography (R-06)** | [layouts/head.php](file:///C:/laragon/www/bajuu-flobiz-ui/application/views/layouts/head.php#L16), [obsidian/head.php](file:///C:/laragon/www/bajuu-flobiz-ui/application/views/obsidian/head.php#L10) | Memakai font `Inter` sebagai font tunggal di storefront maupun panel staf (masuk daftar default AI). | Valid jika memang keputusan brand, tetapi belum ada dokumen `DESIGN.md` yang menuliskan alasan pemilihan tipografi tersebut. |
| **Colored Left Stripe (R-01, R-31)** | [style.css](file:///C:/laragon/www/bajuu-flobiz-ui/assets/css/style.css#L77) | `.section-title::before` membuat garis vertikal gradient 4px di kiri judul section. | Bersifat dekoratif; jika tidak menandai state, dapat disederhanakan. |

### B. Motion, Radius, & Konsistensi

| Kategori (`antislop-ui`) | File & Baris | Temuan | Dampak / Catatan |
|---|---|---|---|
| **Endless Pulse / Loop (R-19)** | [style.css](file:///C:/laragon/www/bajuu-flobiz-ui/assets/css/style.css#L136) | `@keyframes pulse` dengan `box-shadow` merah berulang. | Pastikan hanya dipakai untuk indikator status aktif yang nyata dan bukan loop dekoratif. |
| **Residual Rounded Classes** | [admin/produk/form.php](file:///C:/laragon/www/bajuu-flobiz-ui/application/views/admin/produk/form.php#L71), [admin/produk/index.php](file:///C:/laragon/www/bajuu-flobiz-ui/application/views/admin/produk/index.php#L25), [pos/index.php](file:///C:/laragon/www/bajuu-flobiz-ui/application/views/pos/index.php#L97) | Kelas `rounded-lg` dan `rounded-md` masih tertulis di markup HTML (meski dioverride oleh aturan global `border-radius: 0 !important;` di `style.css`). | Kode CSS/HTML tidak selaras dengan aturan desain `AGENTS.md`. Bersihkan kelas `rounded-*` yang tidak relevan agar markup jujur. |

### C. Performa Media & Script (R-40)

| Kategori (`antislop-ui`) | File & Baris | Temuan | Dampak / Catatan |
|---|---|---|---|
| **Unsized `<img>` (CLS Risk)** | [layouts/header.php](file:///C:/laragon/www/bajuu-flobiz-ui/application/views/layouts/header.php#L18), [obsidian/shell_open.php](file:///C:/laragon/www/bajuu-flobiz-ui/application/views/obsidian/shell_open.php#L108), [pos/index.php](file:///C:/laragon/www/bajuu-flobiz-ui/application/views/pos/index.php#L91), [produk/detail.php](file:///C:/laragon/www/bajuu-flobiz-ui/application/views/produk/detail.php#L12), [produk/_card.php](file:///C:/laragon/www/bajuu-flobiz-ui/application/views/produk/_card.php#L4), dll. | Banyak tag `<img>` belum memiliki atribut `width` dan `height` eksplisit. | Berpotensi menyebabkan layout shift (CLS) saat gambar dimuat. |
| **No `fetchpriority="high"`** | Seluruh `application/views/` | Jumlah kemunculan `fetchpriority` adalah `0`. | Bila ada gambar hero/utama above-the-fold, tambahkan `fetchpriority="high"` dan jangan `loading="lazy"`. |
| **Render-Blocking Tailwind CDN** | [obsidian/head.php](file:///C:/laragon/www/bajuu-flobiz-ui/application/views/obsidian/head.php#L12) | `<script src="https://cdn.tailwindcss.com"></script>` dimuat sinkron di `<head>`. | Sesuai `AGENTS.md`, CDN dibiarkan apa adanya. Catat saja sebagai risiko performa panel staf di koneksi lambat. |

---

## 3. Prioritas Tindak Lanjut (Rekomendasi Jika Disetujui)

1. **Prioritas Rendah / Aman (Tanpa Mengubah Desain):**
   - Rapikan 2 komentar separator `/* ===== ... ===== */` di `assets/css/style.css`.
   - Tambahkan atribut `width`/`height` pada elemen `<img>` utama (logo & kartu produk) untuk mencegah layout shift.
   - Hapus kelas `rounded-md`/`rounded-lg` yang mati/ter-override di view Tailwind.
2. **Prioritas Sedang (Perlu Persetujuan Desain Sesuai `AGENTS.md`):**
   - Kurangi penggunaan `backdrop-blur` dan `radial-gradient` / `box-shadow` glow agar hanya muncul di 1–2 elemen fokus.
   - Dokumentasikan pilihan palet, tipografi (`Inter`), dan alasan desain di `DESIGN.md` agar tidak sekadar terlihat sebagai default.
3. **Di Luar Cakupan / Tidak Disentuh:**
   - CDN Tailwind/Bootstrap tetap dibiarkan sesuai aturan `AGENTS.md`.
   - Tidak ada file aplikasi, controller, model, view, maupun database yang diubah selama audit ini.
