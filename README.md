# Sistem Karcis Parkir

Aplikasi CodeIgniter 4 untuk pencatatan kendaraan masuk dan keluar. Fitur disusun mengikuti materi Modul 1–10: routing dan MVC, layout, migration/model, CRUD, validasi, session, autentikasi, role admin, relasi petugas, pencarian, pagination, upload foto, CSRF, dan pengujian.

## Menjalankan aplikasi

Persyaratan: PHP 8.2+, Composer, ekstensi `intl` dan `mysqli`, serta MySQL/MariaDB.

1. Pastikan layanan MySQL/MariaDB aktif, lalu buat database kosong:

   ```sql
   CREATE DATABASE db_karcis_parkir CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
   ```

2. Salin file `env` menjadi `.env`, lalu sesuaikan konfigurasi:

   ```ini
   CI_ENVIRONMENT = development
   app.baseURL = 'http://localhost:8080/'
   database.default.hostname = localhost
   database.default.database = db_karcis_parkir
   database.default.username = root
   database.default.password =
   database.default.DBDriver = MySQLi
   database.default.port = 3306
   ```

3. Dari folder proyek, jalankan migration dan data demo:

   ```powershell
   php spark migrate
   php spark db:seed DatabaseSeeder
   ```

4. Jalankan server:

   ```powershell
   php spark serve
   ```

5. Buka `http://localhost:8080`.

### Akun demo

| Peran | Email | Kata sandi |
|---|---|---|
| Admin | `admin@parkir.test` | `Parkir123!` |
| Petugas | `petugas@parkir.test` | `Petugas123!` |

Akun ini hanya untuk demo lokal. Ganti atau hapus kredensial demo sebelum deploy.

## Fitur aplikasi

- Registrasi petugas, login/logout dengan session, dan password yang di-hash.
- Dashboard berisi kendaraan aktif, jumlah kendaraan hari ini, dan pendapatan.
- CRUD karcis: kode unik, plat nomor, jenis kendaraan, petugas, waktu masuk/keluar, status, dan biaya.
- Proses kendaraan keluar dengan tarif contoh Rp2.000/jam untuk motor dan Rp5.000/jam untuk mobil; bagian dari satu jam dibulatkan ke atas, minimum satu jam.
- Pencarian kode karcis/plat nomor dan pagination lima baris per halaman.
- Penghapusan karcis hanya untuk admin.
- Upload foto opsional dengan tipe JPG/JPEG/PNG, ukuran maksimum 2 MB, dan nama file acak.
- Validasi form, notifikasi flashdata, escaping output, dan proteksi CSRF pada form POST.

## Struktur data

- `users`: akun petugas/admin, role, dan hash password.
- `karcis`: kode karcis, kendaraan, waktu transaksi, biaya, status, petugas pencatat, dan foto.
- `migrations`: versi migration CodeIgniter.

Migration dapat dibatalkan dengan perintah rollback CodeIgniter pada database pengembangan. Jangan menjalankan rollback/reset pada database yang berisi data penting tanpa backup.

## Pemeriksaan manual

1. Buka `/karcis` tanpa login dan pastikan diarahkan ke `/login`.
2. Login sebagai petugas, cari salah satu plat demo, dan pindah halaman pagination.
3. Buat/edit karcis dan uji validasi plat nomor serta jenis kendaraan.
4. Proses kendaraan keluar dan pastikan waktu/status/biaya berubah.
5. Upload JPG/PNG di bawah 2 MB; pastikan file lain dan file terlalu besar ditolak.
6. Sebagai petugas, pastikan penghapusan ditolak. Login sebagai admin dan pastikan tombol hapus tersedia.
7. Logout dan pastikan halaman karcis kembali meminta login.

Untuk production, ubah environment ke `production`, sesuaikan `app.baseURL` serta kredensial database, arahkan document root web server ke `public/`, dan pastikan `writable/` dapat ditulis.
