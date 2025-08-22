# Sistem Nilai Sekolah - Laravel

<p align="center">
  <img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="300" alt="Laravel Logo">
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-11.x-red.svg" alt="Laravel Version">
  <img src="https://img.shields.io/badge/PHP-8.2+-blue.svg" alt="PHP Version">
  <img src="https://img.shields.io/badge/MySQL-8.0+-orange.svg" alt="MySQL Version">
  <img src="https://img.shields.io/badge/Bootstrap-5.3-purple.svg" alt="Bootstrap Version">
</p>

## Tentang Project

**Sistem Nilai Sekolah** adalah aplikasi web berbasis Laravel yang dirancang untuk mengelola data siswa, guru, mata pelajaran, dan nilai di lingkungan sekolah. Aplikasi ini menggunakan sistem **role-based authentication** dengan tiga level akses berbeda.

### Fitur Utama

- **Authentication & Authorization** dengan 3 role (Admin, Guru, Siswa)
- **Admin Dashboard**: Kelola semua data (CRUD Siswa, Guru, Mapel, Nilai)
- **Guru Dashboard**: Input dan lihat nilai siswa untuk mapel yang diajar
- **Siswa Dashboard**: Lihat nilai sendiri
- **Relasi Database**: Eloquent relationships yang lengkap
- **Modern UI/UX**: Bootstrap 5 dengan desain responsive
- **Data Security**: Validation dan middleware protection

### Teknologi yang Digunakan

- **Backend**: Laravel 11.x, PHP 8.2+
- **Database**: MySQL 8.0+
- **Frontend**: Bootstrap 5.3, Blade Templates
- **Authentication**: Laravel UI
- **Server**: Apache/Nginx (XAMPP/LAMPP recommended)

---

## Instalasi & Setup

### Prerequisites

Pastikan sistem Anda sudah memiliki:

- **PHP** >= 8.2 dengan extensions: OpenSSL, PDO, Mbstring, Tokenizer, XML, Ctype, JSON, BCMath
- **Composer** (Dependency Manager untuk PHP)
- **MySQL** >= 8.0 atau MariaDB >= 10.3
- **Apache/Nginx** Web Server
- **Git** untuk clone repository

> **Rekomendasi**: Gunakan **XAMPP** (Windows/Linux) atau **MAMP** (MacOS) untuk setup environment yang mudah.

---

### Langkah-Langkah Instalasi

#### **1. Clone Repository**
```bash
git clone https://github.com/Mammmzz/nilai-sekolah.git
cd nilai-sekolah
```

#### **2. Install Dependencies**
```bash
composer install
```

#### **3. Setup Environment**
```bash
# Copy file environment
cp .env.example .env

# Generate application key
php artisan key:generate
```

#### **4. Konfigurasi Database**

Buka file `.env` dan sesuaikan konfigurasi database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nilai_sekolah
DB_USERNAME=root
DB_PASSWORD=
```

> **Catatan**: Buat database `nilai_sekolah` di MySQL sebelum melanjutkan.

#### **5. Database Migration & Seeding**
```bash
# Jalankan migration untuk membuat tabel
php artisan migrate

# Isi data awal (opsional)
php artisan db:seed
```

#### **6. Jalankan Aplikasi**
```bash
php artisan serve
```

Buka browser dan akses: **http://localhost:8000**

---

## Login Credentials

Setelah menjalankan seeder, gunakan akun berikut untuk testing:

### Admin
- **Email**: `admin@sekolah.com`
- **Password**: `password`
- **Akses**: Kelola semua data (Siswa, Guru, Mapel, Nilai)

### Guru
- **Email**: `budi@sekolah.com`
- **Password**: `password`
- **Akses**: Input dan lihat nilai untuk mapel yang diajar

### Siswa
- **Email**: `siswa@sekolah.com`
- **Password**: `password`
- **Akses**: Lihat nilai pribadi

---

## Struktur Project

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/          # Controller untuk Admin
│   │   │   ├── DashboardController.php
│   │   │   ├── SiswaController.php
│   │   │   ├── GuruController.php
│   │   │   ├── MapelController.php
│   │   │   └── NilaiController.php
│   │   ├── Guru/           # Controller untuk Guru
│   │   │   ├── DashboardController.php
│   │   │   └── NilaiController.php
│   │   └── Siswa/          # Controller untuk Siswa
│   │       └── DashboardController.php
│   └── Middleware/
│       └── CheckRole.php    # Middleware role-based access
├── Models/
│   ├── User.php            # Model User (Admin, Guru, Siswa)
│   ├── Siswa.php           # Model Siswa
│   ├── Guru.php            # Model Guru  
│   ├── Mapel.php           # Model Mata Pelajaran
│   └── Nilai.php           # Model Nilai
resources/
└── views/
    ├── admin/              # Views untuk Admin
    ├── guru/               # Views untuk Guru
    ├── siswa/              # Views untuk Siswa
    └── auth/               # Views Authentication
routes/
└── web.php                 # Routing aplikasi
```

---

## Database Schema

### Relasi Tabel

```
users (Admin, Guru, Siswa)
├── siswa (belongsTo: users)
│   └── nilai (hasMany: siswa)
├── guru (belongsTo: users)  
│   └── mapel (hasMany: guru)
│       └── nilai (hasMany: mapel)
└── nilai (Junction Table)
    ├── siswa_id (FK)
    └── mapel_id (FK)
```

### Tabel Utama

| Tabel | Deskripsi | Relasi |
|-------|-----------|--------|
| `users` | Data user (admin, guru, siswa) | - |
| `siswa` | Data siswa | belongsTo: users |
| `guru` | Data guru | belongsTo: users |
| `mapel` | Data mata pelajaran | belongsTo: guru |
| `nilai` | Data nilai siswa | belongsTo: siswa, mapel |

---

## Cara Penggunaan

### Sebagai Admin
1. Login dengan akun admin
2. Dashboard admin menampilkan ringkasan data
3. **Kelola Siswa**: Tambah, edit, hapus data siswa
4. **Kelola Guru**: Tambah, edit, hapus data guru
5. **Kelola Mapel**: Tambah, edit, hapus mata pelajaran
6. **Kelola Nilai**: Lihat, tambah, edit, hapus nilai siswa

### Sebagai Guru
1. Login dengan akun guru
2. Dashboard menampilkan mata pelajaran yang diajar
3. **Input Nilai**: Tambah nilai siswa untuk mapel yang diajar
4. **Lihat Laporan**: Monitor nilai siswa per mata pelajaran

### Sebagai Siswa
1. Login dengan akun siswa
2. Dashboard menampilkan nilai pribadi
3. **Lihat Nilai**: Monitor perkembangan nilai per mata pelajaran

---

## Development Setup

### Menambah Data Sample
```bash
# Jalankan seeder untuk data sample
php artisan db:seed --class=UserSeeder
```

### Testing
```bash
# Jalankan unit test
php artisan test
```

### Reset Database
```bash
# Reset database dan jalankan ulang migration + seeding
php artisan migrate:fresh --seed
```

### Debugging
```bash
# Clear cache jika ada masalah
php artisan cache:clear
php artisan config:clear
php artisan view:clear
php artisan route:clear
```

---

## Troubleshooting

### Error: Key too long
**Solusi**: Tambahkan di `AppServiceProvider.php`:
```php
use Illuminate\Support\Facades\Schema;

public function boot()
{
    Schema::defaultStringLength(191);
}
```

### Error: Storage link
**Solusi**: Buat symbolic link untuk storage:
```bash
php artisan storage:link
```

### Error: Permission denied
**Solusi**: Set permission untuk folder storage dan bootstrap:
```bash
sudo chmod -R 775 storage bootstrap/cache
```

---

## Contributing

Kontribusi sangat diterima! Ikuti langkah berikut:

1. Fork repository ini
2. Buat branch feature (`git checkout -b feature/AmazingFeature`)
3. Commit perubahan (`git commit -m 'Add some AmazingFeature'`)
4. Push ke branch (`git push origin feature/AmazingFeature`)
5. Buat Pull Request

---

## License

Project ini menggunakan lisensi [MIT License](https://opensource.org/licenses/MIT).

---

## Author

**Mammmzz**
- GitHub: [@Mammmzz](https://github.com/Mammmzz)
- Repository: [nilai-sekolah](https://github.com/Mammmzz/nilai-sekolah)

---

## Acknowledgments

- [Laravel Framework](https://laravel.com/)
- [Bootstrap](https://getbootstrap.com/)
- [Font Awesome](https://fontawesome.com/)
- Semua contributor yang membantu project ini

---

Jika project ini membantu, jangan lupa berikan star di GitHub!
