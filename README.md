# LapakKu – Marketplace Jual Beli (CodeIgniter 4)

Proyek Tugas 4 (Kelompok/Projek Akhir). Framework: CodeIgniter 4.6 (tanpa PHP native).

## Kebutuhan
- PHP 8.1 atau lebih baru (extension: intl, mbstring, mysqlnd). Di XAMPP, aktifkan `extension=intl` di php.ini.
- MySQL / MariaDB (XAMPP sudah termasuk).

## Cara menjalankan
1. Ekstrak folder `lapakku` (mis. ke `C:\xampp\htdocs\lapakku`).
2. Jalankan Apache + MySQL di XAMPP, buka phpMyAdmin, buat database bernama `lapakku`.
3. Buat tabel sesuai daftar tabel yang diberikan (users, categories, products, conversations, messages).
4. Isi tabel `categories` (Elektronik, Fashion, Kendaraan, Rumah, Hobi).
5. Cek file `.env` (nama database, user, password MySQL).
6. Buka terminal di folder proyek, lalu jalankan:
       php spark serve
7. Buka http://localhost:8080

## Membuat akun admin
Daftar dulu lewat halaman Buat akun, lalu ubah kolom `role` akun tersebut dari `user` menjadi `admin`
di phpMyAdmin. Login ulang agar menu "Kelola kategori" dan "Kelola pengguna" muncul.

## Fitur
- Register, login, logout (password di-hash, session, validasi sisi server, CSRF aktif)
- Role: `user` dan `admin`
  - user: pasang/ubah/hapus iklan miliknya, chat dengan penjual
  - admin: semua hak user + hapus iklan siapa pun, CRUD kategori, kelola pengguna
- CRUD iklan (Create, Read, Update, Delete) + upload foto
- Pencarian, filter kategori, filter lokasi, pagination, riwayat pencarian
- Detail produk, tombol Chat penjual dan Hubungi penjual (WhatsApp)
- Inbox: daftar percakapan, penanda pesan belum dibaca, kirim pesan

## Struktur kode penting
- app/Config/Routes.php          : daftar URL
- app/Config/Filters.php         : alias filter `auth` dan `admin`, CSRF aktif
- app/Filters/                   : AuthFilter (wajib login), AdminFilter (khusus admin)
- app/Controllers/               : Home, Auth, Produk, Inbox, Admin/Kategori, Admin/Users
- app/Models/                    : UserModel, CategoryModel, ProductModel, ConversationModel, MessageModel
- app/Views/                     : tampilan (layouts, home, auth, produk, inbox, admin)
- public/assets/css/style.css    : gaya tampilan
- public/uploads/products/       : foto iklan yang diunggah

## Deployment sederhana
Ubah `CI_ENVIRONMENT` di `.env` menjadi `production`, sesuaikan `app.baseURL`, dan arahkan
document root server ke folder `public`.
