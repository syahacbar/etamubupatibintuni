# E-Tamu Bupati - Sistem Buku Tamu Digital

Aplikasi web sistem buku tamu digital untuk Kantor Bupati dengan fitur manajemen tamu, upload dokumen, dan timeline status kunjungan.

## Fitur Utama

### Authentication & Authorization
- Login/Logout dengan session management
- Role-based access control (Admin, Petugas, Bupati)
- User management oleh administrator

### Dashboard
- Statistik tamu hari ini, bulan ini
- Ringkasan status kunjungan
- Grafik kunjungan bulanan
- Tabel tamu terbaru

### Buku Tamu (CRUD)
- Input data tamu lengkap
- Edit data tamu
- Lihat detail tamu dengan dokumentasi lengkap
- Hapus data tamu
- Search & filter berdasarkan status, prioritas, tanggal
- Pagination

### Dokumen Berkas
- Upload multiple file per tamu
- Support format: PDF, DOC, DOCX, JPG, PNG
- Limit ukuran: 5MB per file
- Download dokumen
- Hapus dokumen
- Preview ukuran & info file

### Status Timeline
- Tracking perubahan status tamu
- Catat siapa dan kapan status berubah
- Keterangan untuk setiap perubahan status
- Timeline history yang rapi

### User Management (Admin Only)
- Tambah user baru
- Edit user (nama, email, role, status aktif)
- Hapus user
- Pengaturan role (Admin, Petugas, Bupati)

## Requirement

- PHP 8.2+
- Laravel 11
- MySQL/MariaDB
- Composer
- Node.js & NPM (untuk asset compilation)

## Installation

### 1. Clone Repository atau Setup Project
```bash
cd c:\laragon\www\e-tamu-bupati
```

### 2. Install Dependencies
```bash
composer install
npm install
```

### 3. Setup Environment
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Konfigurasi Database
Edit file `.env`:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=e_tamu_bupati
DB_USERNAME=root
DB_PASSWORD=
```

Buat database:
```bash
mysql -u root -e "CREATE DATABASE e_tamu_bupati;"
```

### 5. Migration & Seeding
```bash
php artisan migrate --seed
```

Perintah ini akan:
- Membuat semua tabel database
- Membuat 3 user demo (admin, petugas, bupati)
- Membuat 20 data tamu dummy
- Membuat timeline status untuk setiap tamu
- Membuat 10 dokumen sample

### 6. Build Assets
```bash
npm run build
```

### 7. Jalankan Development Server
```bash
php artisan serve
```

Aplikasi akan berjalan di: `http://localhost:8000`

## Demo Credentials

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@example.com | password123 |
| Petugas | petugas@example.com | password123 |
| Bupati | bupati@example.com | password123 |

## Struktur Folder

```
app/
├── Http/
│   ├── Controllers/        # Controller
│   ├── Middleware/         # Custom middleware
│   └── Requests/          # Form request validation
├── Models/                 # Eloquent models
├── Services/              # Business logic layer
├── Repositories/          # Data access layer
└── Helpers/               # Helper functions

database/
├── migrations/            # Database migrations
├── factories/             # Model factories
└── seeders/              # Database seeders

resources/
├── css/                   # Stylesheet
├── js/                    # JavaScript
└── views/                # Blade templates
    ├── auth/             # Auth views
    ├── dashboard/        # Dashboard
    ├── buku-tamu/        # Guest management
    ├── users/            # User management
    └── layouts/          # Layout templates

routes/
├── web.php               # Web routes
└── console.php           # Console commands
```

## Hak Akses Per Role

### Administrator
- ✅ Akses semua fitur
- ✅ Kelola user (CRUD)
- ✅ Lihat laporan/dashboard
- ✅ Kelola data tamu
- ✅ Update status tamu

### Petugas
- ✅ Input tamu baru
- ✅ Edit data tamu
- ✅ Upload berkas tamu
- ✅ Lihat list tamu
- ✅ Update status awal ke "diproses"
- ❌ Tidak bisa hapus tamu
- ❌ Tidak bisa final approve

### Bupati
- ✅ Lihat daftar tamu
- ✅ Approve tamu (ubah status ke "diterima")
- ✅ Tolak tamu (ubah status ke "ditolak")
- ✅ Disposisi tamu
- ✅ Lihat dashboard & laporan
- ❌ Tidak bisa input/edit data tamu
- ❌ Tidak bisa kelola user

## Field Tabel Tamu

| Field | Tipe | Deskripsi |
|-------|------|-----------|
| nama_lengkap | String | Nama lengkap tamu |
| nik | String | Nomor Identitas 16 digit |
| instansi | String | Asal instansi |
| jabatan | String | Jabatan tamu |
| no_hp | String | Nomor HP (format: 0... atau 62...) |
| email | String | Email tamu |
| alamat | Text | Alamat lengkap |
| tujuan_kunjungan | Text | Tujuan kunjungan |
| bertemu_dengan | String | Nama orang yang dituju |
| keperluan | Text | Keperluan kunjungan |
| prioritas | Enum | Biasa / Penting / Sangat Penting |
| tanggal_kunjungan | Date | Tanggal kunjungan |
| jam_kunjungan | Time | Jam kunjungan |
| status | Enum | Menunggu / Diproses / Diterima / Disposisi / Selesai / Ditolak |
| catatan | Text | Catatan tambahan |
| foto | String | Path foto tamu |

## Status Tamu

- **Menunggu**: Tamu baru, belum diproses
- **Diproses**: Tamu sedang diproses oleh petugas
- **Diterima**: Tamu diterima oleh Bupati
- **Disposisi**: Tamu didisposisikan
- **Selesai**: Proses selesai
- **Ditolak**: Permintaan tamu ditolak

## Warna Status Badge

- Menunggu: Secondary (Abu-abu)
- Diproses: Warning (Kuning)
- Diterima: Success (Hijau)
- Disposisi: Primary (Biru)
- Selesai: Dark (Hitam)
- Ditolak: Danger (Merah)

## Validasi Form

### Tamu
- ✅ Nama: Required, max 255 char
- ✅ NIK: Required, numeric, exactly 16 digits, unique
- ✅ No HP: Required, valid phone format
- ✅ Email: Required, valid email format
- ✅ Tanggal Kunjungan: Required, valid date
- ✅ Jam Kunjungan: Required, valid time
- ✅ Foto: Optional, image, max 5MB

### Dokumen
- ✅ File type: PDF, DOC, DOCX, JPG, PNG
- ✅ File size: Max 5MB per file
- ✅ Multiple upload: Support

### User
- ✅ Email: Unique
- ✅ Password: Min 8 char, confirmed
- ✅ Role: Admin / Petugas / Bupati

## Teknologi yang Digunakan

- **Backend**: Laravel 11 Framework
- **Database**: MySQL
- **Frontend**: Bootstrap 5, Blade Template
- **Icons**: Font Awesome 6
- **Charts**: Chart.js
- **Data Tables**: DataTables
- **Alerts**: SweetAlert2
- **ORM**: Eloquent
- **Validation**: Form Request Validation
- **Authentication**: Laravel Built-in Auth

## Security Features

- ✅ SQL Injection Protection (via Eloquent ORM)
- ✅ Mass Assignment Protection (via $fillable)
- ✅ CSRF Protection
- ✅ Password Hashing (Bcrypt)
- ✅ Role-based Access Control (Middleware)
- ✅ Soft Delete untuk data tamu
- ✅ Form validation server-side

## Production Deployment

### 1. Clone to Server
```bash
git clone <repo-url> /var/www/e-tamu-bupati
cd /var/www/e-tamu-bupati
```

### 2. Install & Configure
```bash
composer install --no-dev
cp .env.example .env
php artisan key:generate
```

### 3. Set Permissions
```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data /var/www/e-tamu-bupati
```

### 4. Environment Setup
```bash
# Edit .env untuk production settings
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan migrate --force
php artisan db:seed --force
```

## Support

Untuk informasi lebih lanjut atau masalah teknis, silakan hubungi tim IT.

## License

MIT License

---

**Last Updated**: May 16, 2026
**Version**: 1.0.0

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com/)**
- **[Tighten Co.](https://tighten.co)**
- **[WebReinvent](https://webreinvent.com/)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel/)**
- **[Cyber-Duck](https://cyber-duck.co.uk)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Jump24](https://jump24.co.uk)**
- **[Redberry](https://redberry.international/laravel/)**
- **[Active Logic](https://activelogic.com)**
- **[byte5](https://byte5.de)**
- **[OP.GG](https://op.gg)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
