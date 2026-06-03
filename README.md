# ROYBE — Your Gaming Site

ROYBE adalah platform web berbasis **PHP + MySQL** yang berfungsi sebagai toko game digital sederhana. Proyek ini dirancang untuk mendukung *game developer* (khususnya di Indonesia) dengan menghubungkan mereka ke komunitas gamer, mulai dari pemain kasual hingga profesional.

## Daftar Isi
- [Tentang Proyek](#tentang-proyek)
- [Fitur Utama](#fitur-utama)
- [Teknologi yang Digunakan](#teknologi-yang-digunakan)
- [Struktur Database](#struktur-database)
- [Struktur File](#struktur-file)
- [Cara Menjalankan](#cara-menjalankan)
- [Alur Pengguna](#alur-pengguna)

## Tentang Proyek

ROYBE adalah aplikasi web bertema *gaming* yang dibangun sebagai proyek pembelajaran **PHP prosedural + MySQLi**. Tujuannya untuk menyediakan fitur dasar sebuah toko game:

- Katalog produk (game) dengan fitur pencarian dan filter
- Sistem keranjang belanja (cart)
- Proses checkout sederhana
- Manajemen inventaris game (CRUD)
- Profil pengguna dengan foto, daftar game yang dimiliki, dan riwayat pembelian

Terdapat animasi **arcade 3D** pada halaman utama sebagai elemen visual khas bertema retro-gaming.

## Fitur Utama

### Untuk Pengguna Umum
- **Beranda** — Menampilkan deskripsi platform dan animasi arcade 3D
- **Registrasi & Login** — Sistem autentikasi berbasis session
- **Katalog Game** dengan fitur:
  - Pencarian berdasarkan nama game
  - Filter berdasarkan *platform* (PC, PlayStation, Xbox), *developer*, dan *category* (Action, Adventure, RPG, FPS)
- **Keranjang Belanja** — Tambah, ubah kuantitas, hapus item
- **Checkout** — Konfirmasi pembelian dengan total harga otomatis
- **Profil Pengguna**:
  - Edit data diri (nama, negara, umur, password, foto profil)
  - Daftar **Owned Games** (game yang sudah dibeli)
  - **Purchase Log** (riwayat pembelian)

### Untuk Admin / Pengelola Inventaris
- **Halaman Inventory** — Melihat semua game yang tersedia
- **Tambah Game Baru** (`create_form.php`)
- **Edit Game** (`update_form.php`)
- **Hapus Game** (`delete.php`)

## Teknologi yang Digunakan

| Komponen        | Detail                                                    |
| --------------- | --------------------------------------------------------- |
| Bahasa Backend  | PHP (prosedural, MySQLi)                                  |
| Database        | MySQL / MariaDB                                           |
| Frontend        | HTML5, CSS3 (`style.css`), JavaScript (vanilla)           |
| Web Server      | Apache (via XAMPP)                                        |
| Icon            | [Remix Icon](https://remixicon.com/)                      |
| Font            | Google Fonts — Poppins, Noto Sans Cham                    |
| Penyimpanan Gambar | `LONGBLOB` di MySQL (disimpan sebagai Base64 di UI)    |

## Struktur Database

Database bernama **`roybe`** dengan tabel-tabel berikut:

```
users          → id_user, name, country, age, password, profile_pict
platform       → id_platform, name_platform (PC, PlayStation, Xbox)
developer      → id_developer, name_developer (Ubisoft, EA, Nintendo)
category       → id_category, name_category (Action, Adventure, RPG, FPS)
game           → id_game, name_game, price, id_platform, id_developer, id_category, image
owned_game     → id_owned, id_user, id_game
purchase_log   → id_purchase, id_user, id_game, purchase_date
cart           → id_cart, id_user, id_game, quantity
```

Skema lengkap tersedia di file `sql.txt`.

## Struktur File

```
roybe/
├── index.php          → Halaman beranda dengan animasi arcade 3D
├── header.php         → Template header (logo, navbar, cart icon, profil)
├── footer.php         → Template footer (social media, copyright)
├── db.php             → Koneksi database MySQL
├── style.css          → Stylesheet utama (seluruh halaman)
│
├── login.php          → Halaman login
├── sign-up.php        → Halaman registrasi
├── profile.php        → Profil + owned games + purchase log
│
├── product.php        → Katalog game (search & filter)
├── checkout.php       → Halaman keranjang & checkout
│
├── inventory.php      → Manajemen game (admin view)
├── create_form.php    → Form tambah game baru
├── update_form.php    → Form edit game
├── delete.php         → Proses hapus game
│
└── sql.txt            → Skrip SQL (DDL + seed data)
```

## Cara Menjalankan

Proyek ini menggunakan **XAMPP** sebagai *web server* lokal.

1. **Aktifkan** Apache dan MySQL melalui XAMPP Control Panel.
2. **Salin** folder `roybe` ke direktori:
   ```
   C:\xampp\htdocs\roybe
   ```
3. **Buat database** dengan menjalankan isi file `sql.txt` di *phpMyAdmin* atau klien MySQL lainnya.
4. **Sesuaikan** kredensial pada `db.php` jika diperlukan (default: user `root`, tanpa password).
5. **Akses** melalui browser:
   ```
   http://localhost/roybe/
   ```

## Alur Pengguna

```
Beranda (index.php)
    │
    ├── Sign Up / Login
    │       │
    │       └── Profil (profile.php) ── Owned Games & Purchase Log
    │
    ├── Product (product.php)
    │       │
    │       ├── Tambah ke Cart
    │       │
    │       └── Checkout (checkout.php)
    │               │
    │               └── Pembelian dikonfirmasi → game masuk owned_game
    │
    └── Publish Game (inventory.php)
            │
            ├── Tambah (create_form.php)
            ├── Edit (update_form.php)
            └── Hapus (delete.php)
```

---

> **Catatan**: Proyek ini menggunakan PHP *prosedural* dengan `mysqli`, sehingga rentan terhadap SQL Injection. Untuk pengembangan lebih lanjut, disarankan menggunakan *prepared statement* dan *password hashing* (misalnya `password_hash()`).
