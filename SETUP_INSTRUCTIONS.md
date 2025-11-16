# Setup Instructions

## Quick Start

### 1. Install Dependencies
```bash
composer install
npm install
```

### 2. Setup Environment
```bash
# Copy .env file
cp .env.example .env

# Generate app key
php artisan key:generate
```

### 3. Configure Database
Edit `.env` file:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=vape_inventory
DB_USERNAME=root
DB_PASSWORD=
```

**Important**: Buat database `vape_inventory` di phpMyAdmin atau MySQL terlebih dahulu!

### 4. Upload Login Images
Pastikan file gambar login ada di folder `public/images/`:
- `login 1.jpg` - Background untuk halaman login
- `login 2.jpg` - (Opsional) Referensi untuk create member form

Jika gambar belum ada, halaman login masih bisa digunakan dengan background default.

### 5. Run Migrations & Seeders
```bash
# Run migrations
php artisan migrate

# (Optional) Seed default users
php artisan db:seed
```

Default accounts setelah seeding:
- **Level 1 (Company)**: username: `admin`, password: `password`
- **Level 2 (Manager)**: username: `manager`, password: `password`
- **Level 3 (Vaporista)**: username: `vaporista`, password: `password`

### 6. Build Assets
```bash
# Production build
npm run build

# OR Development mode (with hot reload)
npm run dev
```

### 7. Start Server
```bash
php artisan serve
```

Akses aplikasi di: `http://localhost:8000`

## Testing Login

1. Buka `http://localhost:8000`
2. Login dengan akun default:
   - Username: `admin`
   - Password: `password`
3. Atau buat member baru dengan klik "Create Member"

## Troubleshooting

### Error: Database connection failed
- Pastikan MySQL/XAMPP sudah running
- Pastikan database `vape_inventory` sudah dibuat
- Cek konfigurasi di `.env`

### Error: Image not found
- Pastikan file `login 1.jpg` ada di `public/images/`
- Jika tidak ada, halaman masih bisa digunakan (background akan kosong)

### Error: Class not found
- Jalankan: `composer dump-autoload`
- Pastikan semua dependencies terinstall: `composer install`

### Error: TailwindCSS not working
- Pastikan assets sudah di-build: `npm run build`
- Atau jalankan dev mode: `npm run dev`

## Next Steps

1. Buat stores melalui seeder atau manual di database
2. Test create account level dari dashboard Level 1
3. Test login dengan berbagai role level
4. Implementasi fitur inventory (tahap berikutnya)

