# UMKM Fashion Management System

Sistem manajemen UMKM Fashion berbasis web menggunakan Laravel 12. Platform pendataan dan promosi UMKM beserta produk lokal dengan akses terpisah untuk Admin dan Pemilik UMKM.

## 🚀 Fitur Utama

- **Manajemen UMKM** - CRUD data UMKM (nama, alamat, kontak, deskripsi usaha)
- **Manajemen Produk** - CRUD produk lokal dengan relasi ke UMKM
- **Kategori Produk** - Pengelolaan kategori, produk dapat memiliki multiple kategori
- **Upload Foto Produk** - Multiple foto per produk dengan validasi tipe dan ukuran
- **Pencarian Produk** - Fitur pencarian berdasarkan nama, kategori, atau UMKM
- **Dashboard Admin** - Statistik UMKM, produk, kategori dengan chart
- **Autentikasi** - Login Admin (akses penuh) dan Pemilik UMKM (akses terbatas)
- **Desain Responsif** - Dark theme dengan warna merah-hitam-putih

## 📋 Requirements

- PHP >= 8.2
- Composer
- Node.js & NPM
- MySQL 8.0+

## ⚡ Instalasi

### 1. Clone Repository
```bash
cd c:\UMKM
```

### 2. Install Dependencies
```bash
composer install
npm install
```

### 3. Konfigurasi Environment
```bash
copy .env.example .env
php artisan key:generate
```

### 4. Konfigurasi Database
Edit file `.env` dan sesuaikan konfigurasi database:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=umkm_fashion
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Buat Database
Buat database `umkm_fashion` di MySQL:
```sql
CREATE DATABASE umkm_fashion CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 6. Jalankan Migration & Seeder
```bash
php artisan migrate --seed
php artisan storage:link
```

### 7. Build Assets
```bash
npm run build
```

### 8. Jalankan Server
```bash
php artisan serve
```

Akses aplikasi di: http://localhost:8000

## 🔐 Kredensial Login

### Admin
- **Email:** admin@umkmfashion.com
- **Password:** password123

### Pemilik UMKM (Sample)
- **Email:** budi@example.com | **Password:** password123
- **Email:** siti@example.com | **Password:** password123
- **Email:** ahmad@example.com | **Password:** password123

## 📁 Struktur Database

```
users
├── id, name, email, password, role (admin/umkm_owner)

umkms
├── id, user_id, nama_usaha, alamat, kontak, email, deskripsi, logo

categories
├── id, nama, deskripsi

products
├── id, umkm_id, nama, deskripsi, harga, stok

product_images
├── id, product_id, image_path, is_primary

category_product (pivot)
├── id, category_id, product_id
```

## 🎨 Teknologi

- **Backend:** Laravel 12
- **Frontend:** Blade Templates, Vanilla CSS
- **Database:** MySQL
- **Authentication:** Laravel Breeze
- **Charts:** Chart.js

## 📱 Halaman Aplikasi

### Public
- `/` - Homepage dengan produk unggulan
- `/search` - Pencarian produk dengan filter

### Admin Panel (`/admin`)
- Dashboard dengan statistik dan chart
- Manajemen UMKM
- Manajemen Produk
- Manajemen Kategori

### Panel UMKM Owner (`/umkm-panel`)
- Dashboard statistik pribadi
- Manajemen produk sendiri
- Edit profil UMKM

## 📝 Validasi Upload Foto

- **Format:** JPEG, PNG, JPG, GIF, WebP
- **Maksimal Ukuran:** 2MB per file
- **Storage:** Laravel Storage (public disk)

## 🛠️ Development

```bash
# Jalankan development server
npm run dev

# Dalam terminal terpisah
php artisan serve
```

## 📄 License

MIT License
