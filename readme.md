# 📚 Dokumentasi Proyek Sekolah

## 📌 Deskripsi Proyek

"Sekolah" adalah sebuah portal web berita sekolah yang dibangun dengan teknologi PHP Native dan MySQL. Proyek ini dirancang untuk menampilkan berita sekolah kepada publik dan memberikan fitur login admin untuk mengelola konten berita. Website ini juga didesain responsif dan modern menggunakan Tailwind CSS, dengan tambahan interaktivitas dari SweetAlert dan AOS (Animate on Scroll).

---

## 👨‍💻 Informasi Umum

- **Nama Pengembang:** Jakkob
- **Tanggal Pembuatan:** 27 Juli 2025
- **Teknologi yang Digunakan:**
  - PHP Native
  - MySQL (via Laragon)
  - Tailwind CSS
  - SweetAlert
  - Font Awesome
  - Google Fonts
  - AOS (Animate On Scroll)
- **Tujuan Proyek:** Untuk memenuhi tugas sekolah dengan pembuatan website portal berita SMKN 64 Jakarta

---

## 🚀 Fitur Utama

- Beranda publik untuk melihat berita terbaru
- Halaman detail berita
- Admin login
- Manajemen berita (Tambah, Update, Hapus)
- Responsif dan animatif
- Tampilan modern dan user-friendly

---

## 🗂️ Struktur Folder dan Penjelasan

```
Sekolah/
├── beranda.php              -> Halaman utama publik
├── berita.php               -> Daftar seluruh berita
├── detail_berita.php        -> Halaman detail berita
├── load_berita.php          -> Load dinamis data berita

├── admin/
│   ├── dashboard.php        -> Dashboard admin
│   ├── delete_berita.php    -> Menghapus berita
│   ├── post_berita.php      -> Form tambah berita
│   ├── update_berita.php    -> Edit berita

├── auth/
│   ├── login.php            -> Halaman login admin
│   ├── logout.php           -> Logout admin

├── config/
│   └── koneksi.php          -> Koneksi ke database

├── css/
│   ├── beranda.css          -> CSS tambahan halaman utama
│   ├── font.css             -> Google Font (inter)
│   ├── login.css            -> Style khusus login

├── js/
│   └── beranda.js           -> Interaktivitas beranda (AOS dan lainnya)

├── assets/                  -> Gambar dan video
│   ├── kepala-sekolah.jpg
│   ├── sekolah.jpg
│   ├── smkn64.png
│   ├── tentang.jpeg
│   └── video-bg.mp4
```

---

## 📄 Penjelasan File dan Fungsinya

### 🔹 beranda.php

- Menampilkan tampilan utama untuk pengguna umum
- Terdapat header, hero section, bagian berita terbaru (dari `load_berita.php`)
- Menggunakan Tailwind CSS untuk layout dan tampilan

### 🔹 berita.php

- Menampilkan daftar seluruh berita
- Menggunakan layout grid untuk menampilkan setiap berita yang ditarik dari database

### 🔹 detail\_berita.php

- Halaman individual untuk melihat berita secara detail berdasarkan `id_berita`

### 🔹 load\_berita.php

- Mengambil 3 berita terbaru dari database
- Digunakan di `beranda.php` melalui `include`

### 🔹 config/koneksi.php

- Koneksi ke database MySQL menggunakan mysql

```php
$koneksi = mysqli_connect("localhost","root", "", "db_sekolah");
```

---

### 🔹 auth/login.php

- Form login admin menggunakan POST
- Jika berhasil, disimpan dalam `$_SESSION['login']`
- Redirect ke `admin/dashboard.php`

### 🔹 auth/logout.php

- Menghapus session login dan redirect ke login

---

### 🔹 admin/dashboard.php

- Menampilkan seluruh berita untuk admin
- Fitur update & delete berita
- Memanggil data dari tabel `berita`

### 🔹 admin/post\_berita.php

- Form untuk menambahkan berita baru ke database
- Menggunakan method `POST`
- Validasi input dan penyimpanan gambar

### 🔹 admin/update\_berita.php

- Edit berita yang sudah ada berdasarkan `id_berita`
- Menyimpan data baru dengan SQL `UPDATE`

### 🔹 admin/delete\_berita.php

- Menghapus data berdasarkan `id_berita`
- Redirect kembali ke dashboard

---

## 🎨 Styling (CSS dan JS)

- `Tailwind CSS` digunakan di seluruh halaman untuk styling modern dan responsif
- `SweetAlert` untuk alert konfirmasi & sukses
- `AOS.js` (Animate on Scroll) untuk animasi saat scroll
- `Font Awesome` untuk ikon-ikon pendukung

---

## ▶️ Cara Menjalankan Proyek

### 1. Instalasi Local Server

- Gunakan **Laragon**

### 2. Setup Database

- Import file SQL bernama `sekolah.sql` 
- Pastikan database bernama `sekolah`

### 3. Jalankan Proyek

- Letakkan folder `Sekolah/` ke dalam `C:/laragon/www/`
- Jalankan `http://localhost/Sekolah/beranda.php`

### 4. Login Admin

- Username: `admin`
- Password: `admin` (atau sesuai database Anda)

---

## 📝 Ket Tambahan

- Seluruh data berita disimpan di tabel `berita`
- Gambar berita diunggah ke direktori `/assets/`
- Pastikan file permission `assets/` dapat menampung gambar yang diupload
- Gunakan browser modern untuk tampilan maksimal

---

## 📦 Fitur Tambahan yang Bisa Dikembangkan

- Sistem kategori berita
- Pagination berita
- Halaman galeri foto sekolah
- Dashboard statistik admin
- Fitur komentar

---

## 📍 Penutup

Proyek ini dirancang untuk memberikan pengalaman pengguna yang informatif sekaligus estetis. Dengan memanfaatkan PHP Native, Tailwind CSS, dan berbagai pustaka modern, website ini cocok sebagai prototipe portal berita sekolah. Diharapkan dokumentasi ini membantu Anda memahami setiap bagian proyek.

---

> Dibuat dengan ❤️ oleh **Jakkob** – SMKN 64 Jakarta