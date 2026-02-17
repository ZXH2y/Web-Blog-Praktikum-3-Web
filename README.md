# 🌲 Green Forest Blog - Peduli Lingkungan

Web Blog Berita Peduli Lingkungan dengan tema **Glassmorphism Premium UI**.

## ✨ Fitur

- Sistem Login & Register
- Role Admin & User
- Tambah Postingan dengan Upload Gambar
- Validasi Gambar (JPG, PNG, Max 2MB)
- Pagination 9 postingan per halaman
- Glassmorphism Transparent UI
- Background slideshow hutan dengan animasi
- SweetAlert notifikasi
- Responsive sidebar
- Loading animation
- Custom scrollbar hijau

## 🛠️ Teknologi

- **Laravel 11**
- **TailwindCSS** (CDN)
- **MySQL**
- **Blade Template**
- **SweetAlert2**
- **Lucide Icons**

## 🚀 Cara Menjalankan

### 1. Install Dependencies
```bash
composer install
```

### 2. Setup Environment
```bash
cp .env.example .env
php artisan key:generate
```

### 3. Konfigurasi Database
Edit file `.env` dan sesuaikan konfigurasi MySQL:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=green_forest_blog
DB_USERNAME=root
DB_PASSWORD=
```

Buat database MySQL:
```sql
CREATE DATABASE green_forest_blog;
```

### 4. Migrasi & Seeder
```bash
php artisan migrate --seed
```

### 5. Storage Link
```bash
php artisan storage:link
```

### 6. Jalankan Server
```bash
php artisan serve
```

Buka browser: **http://localhost:8000**

## 👤 Akun Default

| Role  | Email                  | Password |
|-------|------------------------|----------|
| Admin | admin@greenforest.com  | password |
| User  | budi@email.com         | password |
| User  | siti@email.com         | password |
| User  | ahmad@email.com        | password |

## 📂 Struktur Penting

```
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php
│   │   │   ├── BerandaController.php
│   │   │   ├── DashboardController.php
│   │   │   └── PostinganController.php
│   │   └── Middleware/
│   │       └── CekRole.php
│   └── Models/
│       ├── User.php
│       └── Postingan.php
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/views/
│   ├── auth/
│   │   ├── login.blade.php
│   │   └── register.blade.php
│   ├── beranda/
│   │   └── index.blade.php
│   ├── dashboard/
│   │   └── index.blade.php
│   ├── layouts/
│   │   ├── utama.blade.php
│   │   └── aplikasi.blade.php
│   └── postingan/
│       └── tambah.blade.php
└── routes/
    └── web.php
```

## 📝 Lisensi

MIT License
