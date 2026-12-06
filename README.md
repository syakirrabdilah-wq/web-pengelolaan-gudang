# G-Zora Gudang

Aplikasi web **Sistem Pencatatan Gudang Digital** untuk mencatat dan mengelola kategori, barang, stok, dan akun pengguna gudang. Aplikasi ini menggantikan pencatatan manual (buku/Excel) dengan data yang tersimpan terpusat dan hak akses yang dibagi berdasarkan peran.

> Proyek tugas kuliah (Mata Kuliah RPL-2, Politeknik Purbaya) berupa prototipe akademik. Data yang dipakai adalah data contoh (dummy).

## Tampilan Aplikasi

| Login | Dashboard |
|:---:|:---:|
| ![Halaman login](docs/screenshots/login.png) | ![Dashboard superadmin](docs/screenshots/dashboard.png) |

| Data Kategori | Data Barang |
|:---:|:---:|
| ![Halaman data kategori](docs/screenshots/kategori.png) | ![Halaman data barang](docs/screenshots/barang.png) |

**Manajemen User (khusus superadmin)**

![Halaman manajemen user](docs/screenshots/manajemen-user.png)

## Fitur

- **Login dan kontrol akses** dengan email dan password. Percobaan login dibatasi (5 kali per 60 detik), sesi diregenerasi setelah login, dan halaman pengelolaan hanya bisa dibuka setelah login.
- **Dashboard** yang menampilkan jumlah kategori dan barang. Superadmin juga melihat jumlah akun admin.
- **Manajemen kategori**: cari, tambah, ubah, hapus. Nama kategori wajib dan unik. Kategori yang masih dipakai barang tidak dapat dihapus.
- **Manajemen barang**: cari berdasarkan kode atau nama, filter per kategori, tambah, ubah, hapus. Kode barang unik, stok tidak boleh negatif, dan harga bersifat opsional.
- **Manajemen akun admin** (khusus superadmin): cari, tambah, ubah, hapus. Password minimal 8 karakter dan disimpan dalam bentuk hash. Jika admin diedit tanpa password baru, password lama tetap dipakai. Superadmin tidak dapat menghapus akunnya sendiri.
- **Konfirmasi hapus** pada kategori, barang, dan akun admin.
- **Pagination** (10 data per halaman) dengan tema Bootstrap.
- **Data contoh** melalui seeder: 8 kategori dan 24 barang.

## Peran dan Hak Akses

| Fitur | Superadmin | Admin |
|---|:---:|:---:|
| Dashboard | ✅ | ✅ |
| Kategori | ✅ | ✅ |
| Barang | ✅ | ✅ |
| Manajemen akun admin | ✅ | ❌ |

Pembatasan diterapkan pada route dengan middleware peran, dan aksi pada komponen Livewire juga memeriksa peran pengguna.

## Teknologi

- **Backend**: Laravel 13.17, PHP 8.3+
- **Antarmuka interaktif**: Livewire 3 dan Blade
- **UI**: AdminLTE 3 / Bootstrap
- **Database**: MySQL/MariaDB
- **Pengujian**: PHPUnit (`php artisan test`)

## Persyaratan

- PHP 8.3 atau lebih baru
- Composer
- MySQL/MariaDB (misalnya lewat Laragon)

## Instalasi

1. Clone repositori dan masuk ke foldernya.

   ```bash
   git clone https://github.com/syakirrabdilah-wq/web-pengelolaan-gudang.git
   cd web-pengelolaan-gudang
   ```

2. Pasang dependensi PHP.

   ```bash
   composer install
   ```

3. Salin file environment dan buat application key.

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Buat database kosong di MySQL, lalu atur koneksi di `.env`.

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=nama_database_anda
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. Atur akun superadmin di `.env`. Seeder membutuhkan kedua nilai ini dan akan berhenti dengan error jika kosong.

   ```env
   SUPERADMIN_EMAIL=superadmin@example.com
   SUPERADMIN_PASSWORD=ganti-dengan-password-anda
   ```

6. Jalankan migrasi dan seeder.

   ```bash
   php artisan migrate --seed
   ```

7. Jalankan aplikasi, lalu buka `http://localhost:8000` dan login memakai akun superadmin di atas.

   ```bash
   php artisan serve
   ```

> Jika memakai Laragon, aplikasi juga dapat dibuka lewat virtual host Laragon tanpa `php artisan serve`.

## Menjalankan Tes

```bash
php artisan test
```

Tes mencakup login, pembatasan akses, dashboard, profil, CRUD kategori dan barang, validasi data, aturan akun admin, serta markup pagination.

## Struktur Singkat

```
app/
  Http/Middleware/EnsureUserHasRole.php   # pembatasan akses berdasarkan peran
  Livewire/
    Auth/Login.php
    Dashboard.php
    Superadmin/{Kategori,Barang,User}/Index.php
    Admin/Barang/Index.php
  Models/{User,Category,Item}.php
database/
  migrations/                             # users, categories, items
  seeders/                                # DatabaseSeeder, DummyInventorySeeder
resources/views/                          # layout AdminLTE dan view Livewire
routes/web.php
tests/Feature/                            # tes alur MVP
```

## Model Data

- `users`: akun pengguna dengan kolom peran (`superadmin` atau `admin`).
- `categories`: `name` (unik), `description` (opsional).
- `items`: `code` (unik), `name`, `category_id` (foreign key ke `categories`, dengan `restrictOnDelete`), `unit`, `stock`, `price` (opsional).

Satu kategori dapat memiliki banyak barang, dan setiap barang terhubung ke satu kategori.

## Status dan Rencana Pengembangan

Fitur MVP (login, dashboard, CRUD kategori dan barang, manajemen akun admin) sudah berjalan. Hal berikut belum dikerjakan:

- [ ] Transaksi stok masuk/keluar dan riwayat perubahan stok
- [ ] Peringatan stok menipis
- [ ] Upload foto barang
- [ ] Ekspor laporan (PDF/Excel)
- [ ] Deployment dan CI/CD

Saat ini stok diubah langsung pada data barang.

## Pengembang

M. Fatah Syakir A. (NIM 2502041), Teknik Informatika.
