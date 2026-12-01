# Praktikum 10 - PHP OOP dan Framework Modular

## Deskripsi
Project ini dibuat untuk memenuhi tugas Praktikum 10 Pemrograman Web. Project menerapkan konsep Object Oriented Programming (OOP) menggunakan PHP dan pengembangan aplikasi dengan struktur modular.

## Tujuan Praktikum
1. Memahami konsep class dan object.
2. Memahami constructor dan property.
3. Memahami hak akses public, private, dan protected.
4. Membuat class Form untuk mengelola input.
5. Membuat class Database untuk koneksi dan pengolahan data.
6. Mengembangkan aplikasi dengan struktur modular.
7. Memahami routing dan penggunaan front controller.
8. Menerapkan operasi CRUD (Create, Read, Update, Delete).

## Teknologi yang Digunakan
- PHP
- MySQL
- Apache
- XAMPP
- Visual Studio Code
- Browser

## Persyaratan
- XAMPP sudah terinstal.
- Apache dan MySQL aktif.
- Browser untuk menjalankan aplikasi.
- Database MySQL sesuai konfigurasi project.

## Instalasi dan Menjalankan Project

1. Jalankan XAMPP Control Panel.
2. Aktifkan Apache dan MySQL.
3. Buat database sesuai nama yang digunakan pada konfigurasi project.
4. Sesuaikan konfigurasi koneksi database jika diperlukan.
5. Buka browser.
6. Jalankan aplikasi melalui alamat:

   `http://localhost/lab10_php_oop/`

## Struktur Folder

```text
lab10_php_oop/
│
├── class/
│   ├── Database.php
│   └── Form.php
│
├── config/
│
├── helpers/
│
├── module/
│   ├── artikel/
│   └── kategori/
│
├── modules/
│   └── user/
│
├── template/
│
├── index.php
├── .htaccess
└── README.md
```

## Fitur dan Materi

### 1. Class dan Object
Mempelajari pembuatan class, object, property, method, dan constructor.

### 2. Class Form
Membuat form dinamis dengan berbagai jenis input, seperti:
- Text
- Email
- Password
- Radio
- Select
- Checkbox
- Textarea

### 3. Class Database
Mengelola koneksi database dan operasi pengolahan data menggunakan PHP dan MySQL.

### 4. Framework Modular
Memisahkan aplikasi menjadi beberapa bagian, seperti class, module, template, helper, dan konfigurasi.

### 5. Routing
Menggunakan `index.php` sebagai front controller untuk menentukan halaman yang akan ditampilkan.

### 6. CRUD
Mengelola data melalui fitur tambah, tampil, ubah, dan hapus.

## Pengujian Aplikasi

Pengujian dilakukan menggunakan browser dengan alamat berikut:

| Pengujian | URL |
|---|---|
| Halaman utama | `http://localhost/lab10_php_oop/` |
| Daftar user | `http://localhost/lab10_php_oop/index.php?page=user/list` |
| Tambah user | `http://localhost/lab10_php_oop/index.php?page=user/add` |
| Daftar artikel | `http://localhost/lab10_php_oop/index.php?page=artikel/index` |
| Tambah artikel | `http://localhost/lab10_php_oop/index.php?page=artikel/tambah` |
| Daftar kategori | `http://localhost/lab10_php_oop/index.php?page=kategori/index` |
| Tambah kategori | `http://localhost/lab10_php_oop/index.php?page=kategori/tambah` |
| Ubah kategori | `http://localhost/lab10_php_oop/index.php?page=kategori/ubah&id=1` |
| Pengujian 404 | `http://localhost/lab10_php_oop/index.php?page=halaman-tidak-ada` |

Catatan: ID kategori pada URL ubah harus disesuaikan dengan ID data yang tersedia di database.

## Keamanan
Project menerapkan beberapa konsep keamanan, antara lain:
- Validasi input pengguna.
- Penggunaan prepared statement untuk query database.
- Pembatasan route menggunakan whitelist.
- Penggunaan `htmlspecialchars()` untuk membantu mencegah XSS.

## Kendala dan Solusi
Kendala yang ditemukan selama praktikum adalah beberapa URL dengan format pendek belum dapat diakses. Sebagai solusi, pengujian halaman dilakukan menggunakan URL panjang melalui parameter `index.php?page=...`.

## Kesimpulan
Melalui Praktikum 10, mahasiswa dapat memahami penerapan konsep OOP pada PHP, penggunaan class Form dan Database, pengembangan aplikasi modular, serta pengelolaan halaman menggunakan routing dan front controller.
```

**Catatan:** Struktur folder di README perlu disesuaikan jika nama folder pada project-mu berbeda.