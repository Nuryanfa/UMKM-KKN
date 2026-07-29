# Style Guide Komponen — Desa Mandiri (Tailwind CSS)

Kamus visual tunggal. Semua developer/AI generator merujuk ke sini untuk komponen kecil, bukan menebak ulang dari screenshot halaman.

**Revisi v2 (mengikuti Addendum SRS v1.2):** File ini sebelumnya ditulis dalam syntax Bootstrap 5, sekarang direvisi penuh ke **Tailwind CSS** sesuai pivot resmi. Token nilai (warna, radius, shadow) TIDAK berubah — hanya cara menulisnya. Implementasi nyata sebaiknya dibungkus jadi Blade Component (`<x-button>`, `<x-badge>`, dst.) sesuai `addendum-srs-v1.2.md` Section 3, bukan class Tailwind mentah ditulis berulang di tiap halaman.

---

## 0. Tailwind Config — Token Dasar

Tambahkan ke `tailwind.config.js` supaya token bisa dipanggil sebagai nama semantik (`bg-primary`, `text-primary`, dst.), bukan hex code mentah tersebar di banyak file:

```js
theme: {
  extend: {
    colors: {
      primary: {
        DEFAULT: '#1F4D2C',
        dark: '#163A20',
      },
      secondary: '#C9A24B',
      surface: '#FAF8F3',
    },
    borderRadius: {
      card: '1rem',
    },
    boxShadow: {
      soft: '0 8px 30px rgba(0,0,0,0.06)',
    },
    fontFamily: {
      sans: ['Plus Jakarta Sans', 'system-ui', 'sans-serif'],
    },
  },
}
```

---

## 1. Tombol (Button)

| State | Tailwind Class |
|---|---|
| Primary — Default | `bg-primary text-white rounded-full px-4 py-2 font-semibold` |
| Primary — Hover | `hover:-translate-y-px transition-transform duration-250` (warna tetap sama) |
| Primary — Active/Pressed | `active:translate-y-0 active:bg-primary-dark` |
| Primary — Disabled | `disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:translate-y-0` |
| Outline/Secondary — Default | `border border-primary text-primary bg-transparent rounded-full` |
| Outline — Hover | `hover:bg-primary/5` (border tetap) |
| Ghost (di atas foto/hero) | `border border-white text-white bg-transparent` |
| Icon Button (mis. trash di keranjang) | `rounded-full w-10 h-10 flex items-center justify-center hover:text-red-400` |
| Ukuran minimum | `min-h-[44px] px-5` (touch-friendly) |

Implementasi sebagai komponen: `<x-button variant="primary|outline|ghost" size="md|sm">`.

---

## 2. Badge / Status Label

| Status | Tailwind Class |
|---|---|
| Kategori produk (netral) | `bg-primary/10 text-primary` |
| Stok: Tersedia | `bg-green-100 text-green-700` |
| Stok: Terbatas | `bg-yellow-100 text-yellow-700` |
| Stok: Habis | `bg-gray-100 text-gray-500` (netral, bukan merah) |
| Pesanan: Baru | `bg-yellow-100 text-yellow-700` |
| Pesanan: Diproses | `bg-blue-100 text-blue-700` |
| Pesanan: Selesai | `bg-green-100 text-green-700` |
| Pesanan: Dibatalkan | `bg-red-100 text-red-600` — teks No. Pesanan terkait diberi `line-through text-gray-400` |

Semua badge: `rounded-full px-3 py-1 text-xs font-medium`, tanpa border, tanpa shadow.

Implementasi sebagai komponen: `<x-badge type="success|warning|info|danger|neutral">`.

---

## 3. Avatar Inisial

Dipakai di tabel manapun yang menampilkan nama orang (Kelola Pesanan, Kelola User, dll) — konsisten di semua tabel yang menampilkan nama, termasuk "Pesanan Terbaru" di Dashboard Admin.

- Bentuk: `w-9 h-9 rounded-full flex items-center justify-center bg-primary/10 text-primary font-semibold text-sm`
- Variasi warna latar bisa dirotasi dari beberapa opsi (`bg-primary/10`, `bg-secondary/10`, `bg-blue-100`, `bg-green-100`) berdasarkan huruf pertama nama, supaya tabel dengan banyak baris tidak monoton
- Posisi: selalu di kiri nama, `gap-2`

---

## 4. Form Input

| State | Tailwind Class |
|---|---|
| Default | `border border-[#E8E4DA] rounded-lg px-3 py-2 bg-white w-full` |
| Focus | `focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/10` |
| Error | `border-red-500`, teks error `text-xs text-red-500 mt-1` — JANGAN pakai alert popup |
| Disabled | `disabled:bg-gray-50 disabled:text-gray-400 disabled:cursor-not-allowed` |
| Label | Selalu di atas field, `text-xs font-medium text-gray-500 mb-1 block` |
| Textarea | Class sama seperti input, `min-h-[100px]` |
| Dropdown/Select | Class sama seperti input, tambahkan chevron icon kanan (`appearance-none` + icon custom) |
| Upload foto | `border-2 border-dashed border-[#E8E4DA] rounded-lg p-8 text-center hover:border-primary/40 transition-colors`, icon upload di tengah, teks "Klik atau seret foto ke sini", preview thumbnail muncul setelah upload dengan tombol hapus kecil di pojok |

Implementasi sebagai komponen: `<x-input>`, `<x-select>` — sudah mendukung error message dan old-value binding sesuai laporan implementasi terakhir.

---

## 5. Card

| Jenis | Tailwind Class |
|---|---|
| Card Produk | `rounded-card shadow-soft overflow-hidden`, foto rasio 1:1 atau 4:3 konsisten di SEMUA card, hover: `hover:-translate-y-1 [&_img]:hover:scale-105 transition-all duration-300` |
| Card Kategori | Sama seperti card produk, foto full-bleed dengan overlay gradient bawah (`bg-gradient-to-t from-black/55 to-transparent`) + label putih |
| Card Statistik (dashboard) | `rounded-lg shadow-soft p-4`, angka besar `text-4xl font-bold text-primary`, label `text-xs text-gray-500` |
| Card Testimoni | `rounded-card bg-white p-4`, foto bulat kecil (`w-12 h-12 rounded-full`) + nama + quote pendek, TANPA rating bintang |

Implementasi sebagai komponen: `<x-card>` sebagai container dasar shadow+radius, dikombinasikan dengan konten spesifik tiap jenis card.

---

## 6. Empty State

Dipakai di: keranjang kosong, hasil pencarian kosong, belum ada produk (dashboard UMKM), belum ada pesanan.

Spesifikasi: ilustrasi/icon sederhana ukuran sedang (`w-24 h-24`), warna monokrom `text-primary/20`, teks singkat 1 kalimat (`text-lg font-medium`), 1 CTA opsional di bawahnya kalau relevan. Semua `text-center py-16`.

---

## 7. Loading State

- Skeleton loading untuk card: `animate-pulse bg-gray-200 rounded-card` mengikuti bentuk card asli — BUKAN spinner generik
- Tombol saat proses submit: teks berubah jadi "Memproses..." + spinner kecil putih (`animate-spin`) di kiri teks, tombol `disabled`
- JANGAN pakai spinner full-page yang menutup seluruh layar — cukup di area yang relevan saja

---

## 8. Notifikasi / Toast

- Sukses: `bg-green-50 border-l-4 border-green-500`, icon centang
- Error: `bg-red-50 border-l-4 border-red-500`, icon seru
- Posisi: `fixed top-4 right-4`, auto-dismiss 4 detik, bisa ditutup manual
- Teks singkat dan literal: "Produk berhasil ditambahkan", bukan pesan teknis

---

## Cara Pakai
Ini adalah acuan TOKEN dan class Tailwind mentah. Untuk implementasi nyata di kode, bungkus semuanya jadi Blade Component (`resources/views/components/`) sesuai `addendum-srs-v1.2.md` — jangan tulis class Tailwind panjang berulang-ulang di tiap file view, itu justru menghilangkan manfaat maintainability yang sudah dibangun lewat Component Architecture.
