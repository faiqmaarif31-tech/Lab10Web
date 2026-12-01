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

| Pengujian | 
|---|---|

| Halaman utama |
screenshot: ![image alt](image url)(https://github.com/faiqmaarif31-tech/Lab10Web/blob/ddf50fd38a475ffb357ffaac8e1e0595a5760705/Screenshot%202026-12-01%20192325.png)

| Data Barang | 
screenshot: ![image alt](image url)(https://github.com/faiqmaarif31-tech/Lab10Web/blob/faa06a15f26fe0642d1564731f1e3c2a5f27ae98/Screenshot%202026-12-01%20210918.png)

| Tambah Barang | 
screenshot:![image alt](image url)(https://github.com/faiqmaarif31-tech/Lab10Web/blob/c5255ee3aa9804d69604c849b435b289daacc727/Screenshot%202026-12-01%20210926.png)

| Daftar artikel | 
screenshot: ![image alt](image url)(https://github.com/faiqmaarif31-tech/Lab10Web/blob/18d952b48987e2f30025767f808542ac7fb60833/Screenshot%202026-12-01%20210935.png)

| Tambah artikel | 
screenshot: ![image alt](image url)(https://github.com/faiqmaarif31-tech/Lab10Web/blob/21dcbdd9a7a6c3808e25caddeb0e6bc1f5f28125/Screenshot%202026-12-01%20210945.png)

| Daftar kategori | 
screenshot: ![image alt](image url)(https://github.com/faiqmaarif31-tech/Lab10Web/blob/171fe2407463e1583bc5490e8e8f367eb93c4d98/Screenshot%202026-12-01%20210957.png)

| Tambah kategori | 
screenshot: ![image alt](image url)(https://github.com/faiqmaarif31-tech/Lab10Web/blob/fe11a2ae8f7e48854d63c528c46fef8e54c7e713/Screenshot%202026-12-01%20222505.png)

| Pengujian 404 | 
screenshot: ![image alt](image url)(https://github.com/faiqmaarif31-tech/Lab10Web/blob/8b77d3a3ebf969274c355eda033fc01d5fdf3322/Screenshot%202026-12-01%20211440.png)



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

