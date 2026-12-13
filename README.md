# Cahaya Sembahyang — Website UMKM Perlengkapan Sembahyang

Proyek mata kuliah **Web Programming**: toko online UMKM alat sembahyang Tionghoa.
Dibangun dengan **Laravel 13 + Bootstrap 5**, ditambah **efek 3D React Three Fiber** di halaman beranda.

Backend (produk, keranjang, checkout, akun pembeli, panel admin, laporan) berasal dari repo
`tiaaanGrrr/WebProg-Laravel`. Versi ini merombak **seluruh tampilan** dan menambahkan efek mewah.

---

## Yang baru di versi ini

| Bagian | Isi |
|---|---|
| **Hero 3D** | Hiolo kuningan berkaki tiga, 3 batang hio dengan bara menyala, asap dupa (shader partikel), lentera merah berayun, debu emas, efek *bloom*. Kamera mengikuti kursor & scroll. |
| **Lentera 3D** | Section hitung mundur **Imlek 2578 (6 Feb 2027)** dengan lentera 3D interaktif. |
| **Animasi** | Preloader segel emas, *smooth scroll* (Lenis), judul muncul per kata (GSAP), parallax, kartu produk *3D tilt* + kilau, tombol magnetik, counter angka, pita berjalan, cahaya kursor. |
| **Bootstrap 5** | Dikustom lewat SCSS (`resources/scss/_variables.scss`): navbar, offcanvas keranjang, toast, dropdown, form, tabel, pagination. |
| **Halaman** | Beranda, katalog (filter kategori + cari + urutkan), detail produk (zoom gambar), checkout, pesanan saya, login/daftar, panel admin bergaya sidebar. |
| **Hemat performa** | three.js hanya dimuat di beranda; kualitas 3D turun otomatis jika FPS rendah; render berhenti saat kanvas tidak terlihat; menghormati *prefers-reduced-motion*. |

---

## 1. Persiapan (sekali saja)

Install di laptop:

1. **PHP 8.4 atau lebih baru** + **Composer** → paling mudah pakai [Laravel Herd](https://herd.laravel.com) (Windows/Mac) atau Laragon.
   > ⚠️ `composer.lock` memakai Symfony 8 yang **wajib PHP ≥ 8.4**. Jika PHP-mu 8.3, jalankan `composer update` (bukan `composer install`).
2. **Node.js 20+** (sudah termasuk npm) → https://nodejs.org
3. **VS Code** + extension yang disarankan:
   - *Laravel* (resmi) atau *Laravel Blade Snippets*
   - *PHP Intelephense*
   - *ES7+ React/Redux/React-Native snippets*
   - *SCSS IntelliSense*

Cek di terminal:

```bash
php -v        # harus 8.4.x atau lebih
composer -V
node -v
npm -v
```

## 2. Buka proyek di VS Code

1. Ekstrak `cahaya-sembahyang.zip` ke folder kerja, misalnya `D:\Kuliah\WebProg\cahaya-sembahyang`.
2. VS Code → **File → Open Folder…** → pilih folder tersebut.
3. Buka terminal: **Terminal → New Terminal** (Ctrl + `).

## 3. Install & jalankan

Jalankan **berurutan** di terminal VS Code:

```bash
composer install
npm install

# Windows (PowerShell): copy .env.example .env
cp .env.example .env
php artisan key:generate

# Database SQLite (bawaan, tanpa XAMPP)
php artisan migrate --seed
```

> Di Windows, jika `migrate` bertanya *"database.sqlite does not exist, create it?"* jawab **yes**.

Lalu buka **dua terminal** (klik ikon ➕ di panel terminal):

```bash
# Terminal 1 — server Laravel
php artisan serve

# Terminal 2 — Vite (Bootstrap, SCSS, React 3D) dengan hot reload
npm run dev
```

Buka **http://127.0.0.1:8000** 🎉

> Untuk presentasi/deploy tanpa `npm run dev`, jalankan sekali `npm run build`.

## 4. Buat akun admin

```bash
php artisan app:create-admin admin@toko.test
```

Masukkan password saat diminta, lalu login di **http://127.0.0.1:8000/admin/login**.

### Demo pembayaran QR

Setelah checkout, pembeli masuk ke halaman QR. Halaman itu mengecek status pesanan tiap 2 detik dan
berubah sendiri menjadi **Pembayaran Berhasil** begitu pesanan lunas. Ada dua cara membayarnya:

- **Di laptop saja:** tekan **Simulasikan Pembayaran**.
- **Scan pakai HP** (HP dan laptop di Wi-Fi yang sama): jalankan `php artisan serve --host=0.0.0.0`, lalu buka situs
  di laptop lewat IP Wi-Fi laptop (lihat `ipconfig`), misalnya `http://192.168.1.10:8000`. Isi QR mengikuti alamat
  yang sedang dibuka, jadi QR dari `127.0.0.1` tidak bisa dibuka di HP.

## 5. (Opsional) Pakai MySQL / XAMPP

Ubah `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cahaya_sembahyang
DB_USERNAME=root
DB_PASSWORD=
```

Buat database `cahaya_sembahyang` di phpMyAdmin, lalu `php artisan migrate:fresh --seed`.

## 6. ⚠️ Yang perlu kalian isi sendiri

| Apa | Di mana |
|---|---|
| Nama toko, alamat, telepon, WhatsApp, email, Instagram, link Shopee | `.env` (bagian `TOKO_…`) atau `config/toko.php` |
| Foto produk asli toko | Upload lewat **Admin → Kelola Produk**, atau ganti file di `public/images/cahaya/` |
| Daftar produk & harga asli | Admin panel, atau `database/seeders/ProductSeeder.php` |
| Testimoni pelanggan asli | `resources/views/home.blade.php` (bagian *TESTIMONI*) |
| Cerita/sejarah toko | `resources/views/home.blade.php` (bagian *HERITAGE*) |
| Tanggal Imlek berikutnya (setelah Feb 2027) | `TOKO_IMLEK_TANGGAL` di `.env` |

## 7. Struktur file penting

```
resources/
├── scss/
│   ├── _variables.scss   ← warna & token Bootstrap (ganti tema di sini)
│   ├── _theme.scss       ← semua komponen & efek kustom
│   └── app.scss          ← import Bootstrap
├── js/
│   ├── app.js            ← entry: Bootstrap, katalog, memuat 3D
│   ├── cart.js           ← keranjang (localStorage → checkout Laravel)
│   ├── effects.js        ← GSAP, Lenis, tilt, countdown, preloader
│   └── three/            ← React Three Fiber
│       ├── objects.jsx       (Hiolo, Hio, Asap, Lentera)
│       ├── HeroScene.jsx     (scene beranda)
│       ├── LanternScene.jsx  (scene Imlek)
│       └── mount.jsx         (memasang React ke <div data-three="…">)
└── views/
    ├── layouts/app.blade.php, layouts/admin.blade.php
    ├── home.blade.php, products/, checkout/, orders/, auth/, admin/
    └── partials/ (header, footer, cart, product-card, page-hero, …)
config/toko.php            ← identitas toko
```

**Cara kerja React di Laravel:** halaman tetap Blade biasa. Di Blade cukup taruh
`<div data-three="hero"></div>`; `mount.jsx` akan memasang komponen React 3D ke div itu
("React island"). Jadi syarat tugas **Laravel + Bootstrap** tetap terpenuhi.

## 8. Menjalankan tes

```bash
php artisan test
```

72 tes fitur (checkout, stok, admin, laporan, akun pembeli) dari repo asal tetap lulus.

## 9. Masalah umum

| Gejala | Solusi |
|---|---|
| `Vite manifest not found` | Jalankan `npm run dev` (atau `npm run build`). |
| Halaman polos tanpa gaya | Terminal `npm run dev` belum jalan / tertutup. |
| `Your php version does not satisfy…` | Upgrade ke PHP 8.4, atau jalankan `composer update`. |
| 3D tidak muncul | Browser/laptop tanpa WebGL → otomatis memakai gambar cadangan. Coba Chrome/Edge terbaru & aktifkan *hardware acceleration*. |
| 3D patah-patah | Normal di laptop tanpa GPU; kualitas otomatis diturunkan. |
| `could not find driver (sqlite)` | Aktifkan `extension=pdo_sqlite` & `sqlite3` di `php.ini`, atau pakai MySQL. |

---

Catatan: transaksi bersifat **demo** (pembayaran QR hanya simulasi, bukan QRIS asli). Font: Cinzel & Inter (SIL OFL), Noto Serif SC (Google Fonts).
