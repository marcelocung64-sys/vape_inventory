# Vape Inventory & Member System

Sistem Inventory & Member untuk Vape Shop yang dapat diakses dari handphone, tablet, dan laptop (responsive).

## Teknologi

- **Backend**: Laravel 12 + PHP 8.2+ + Composer
- **Frontend**: HTML + TailwindCSS 4 + JavaScript
- **Database**: MySQL
- **Environment**: XAMPP
- **Version Control**: Git/GitHub

## Fitur

### 1. Login System
- Halaman login dengan background gambar toko vape
- Card login semi-transparan dengan efek blur (`backdrop-blur-md`)
- Form Create Member dengan validasi
- Redirect otomatis berdasarkan role setelah login

### 2. Role System (4 Level)

#### Level 1 - Company (Super Admin)
- Full Access
- Bisa create toko (multiple)
- Bisa create akun Level 2, 3, 4
- Bisa atur hak akses manager
- Bisa ACC delete barang
- Bisa ACC promo
- Dashboard: `/inventory/dashboard`

#### Level 2 - Manager
- Bisa manage satu atau lebih toko
- Bisa input pembelian
- Bisa input pengeluaran operasional
- Bisa ACC delete barang
- Bisa ACC promo
- Conditional report access (jika `can_view_report = true`)
- Dashboard: `/inventory/dashboard`

#### Level 3 - Vaporista
- Bisa berpindah toko
- Bisa input penjualan
- Tidak bisa melihat laporan
- Tidak punya akses ACC
- Dashboard: `/inventory/dashboard`

#### Level 4 - Member (Customer)
- Hanya bisa lihat poin
- Tidak boleh masuk halaman inventory
- Dashboard: `/member/dashboard`

### 3. Create Account Level (Level 1 Only)
- Modal form untuk create akun Level 2, 3, atau 4
- Assign stores untuk Level 2 dan 3
- Set permissions untuk Manager

### 4. Change Password
- Halaman khusus untuk Admin (Level 1) dan Member (Level 4)
- Form berisi Current, New, dan Confirm Password dengan validasi TailwindCSS
- Endpoint `POST /user/change-password` dengan proteksi middleware
- Response sukses: `"Password berhasil diubah."`
- Response error mengikuti requirement (`403` untuk level 2 & 3)

## Instalasi

### 1. Clone Repository
```bash
git clone <repository-url>
cd vape_inventory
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

Edit file `.env` dan sesuaikan konfigurasi database:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=vape_inventory
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Upload Login Images
Pastikan file gambar login ada di folder `public/images/`:
- `login 1.jpg` (untuk background login)
- `login 2.jpg` (opsional, referensi)

### 5. Run Migrations
```bash
php artisan migrate
```

### 6. Build Assets
```bash
npm run build
```

atau untuk development:
```bash
npm run dev
```

### 7. Create Default Company Account (Level 1)
Jalankan tinker atau buat seeder:
```bash
php artisan tinker
```

Kemudian:
```php
use App\Models\User;
use Illuminate\Support\Facades\Hash;

User::create([
    'username' => 'admin',
    'password' => Hash::make('password'),
    'role_level' => 1,
    'can_delete' => true,
    'can_view_report' => true,
    'can_create_member' => true,
    'can_create_promo' => true,
]);
```

### 8. Run Server
```bash
php artisan serve
```

Akses aplikasi di: `http://localhost:8000`

### 9. Change Password Endpoint
```http
GET  /user/change-password   # Form change password (Level 1 & 4 saja)
POST /user/change-password   # Ganti password
```

Body (POST):
```json
{
  "current_password": "********",
  "new_password": "********",
  "new_password_confirmation": "********"
}
```

Possible responses:
- `200 OK` + `"Password berhasil diubah."`
- `403 Forbidden` + `"Anda tidak memiliki akses untuk mengganti password."`
- `422 Unprocessable Content` + detail validasi (current salah, confirm mismatch, dll)

## Struktur Database

### Tabel `users`
- `id` - Primary key
- `username` - Unique username
- `password` - Hashed password (bcrypt)
- `phone` - Nomor telepon (nullable)
- `role_level` - Level role (1-4)
- `assigned_stores` - JSON array store IDs (untuk level 2 dan 3)
- `can_delete` - Boolean
- `can_view_report` - Boolean
- `can_create_member` - Boolean
- `can_create_promo` - Boolean
- `timestamps`

### Tabel `stores`
- `id` - Primary key
- `name` - Nama toko
- `address` - Alamat toko
- `phone` - Nomor telepon toko
- `is_active` - Status aktif
- `timestamps`

### Tabel `transactions`
- `id` - Primary key
- `store_id` - Foreign key ke stores
- `user_id` - Foreign key ke users
- `type` - Jenis transaksi (purchase, sale, expense)
- `amount` - Jumlah
- `description` - Deskripsi
- `items` - JSON array items
- `timestamps`

## Routes

### Public Routes
- `GET /` - Redirect ke login
- `GET /login` - Halaman login
- `POST /login` - Proses login
- `POST /create-member` - Create member account
- `POST /logout` - Logout

### Member Routes (Level 4)
- `GET /member/dashboard` - Member dashboard

### Inventory Routes (Level 1, 2, 3)
- `GET /inventory/dashboard` - Inventory dashboard

### Role Management Routes (Level 1 only)
- `GET /role/create-account` - Form create account
- `POST /role/create-account` - Proses create account

## Middleware

- `auth` - Check authentication
- `role:1,2,3` - Check role level
- `block.member` - Block members from inventory pages
- `redirect.role` - Redirect based on role

## Development

### Run Development Server
```bash
php artisan serve
npm run dev
```

### Run Migrations
```bash
php artisan migrate
php artisan migrate:fresh  # Reset database
```

### Clear Cache
```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

## Catatan

- Pastikan gambar login (`login 1.jpg`) sudah di-upload ke folder `public/images/`
- Untuk XAMPP, pastikan MySQL service sudah running
- Database harus dibuat terlebih dahulu sebelum menjalankan migration
- Default port Laravel: 8000

## Next Steps (Future Development)

- [ ] Implementasi fitur inventory (input pembelian, penjualan, pengeluaran)
- [ ] Sistem poin untuk member
- [ ] Laporan barang
- [ ] ACC delete barang
- [ ] ACC promo
- [ ] Multi-store management
- [ ] Dashboard analytics

## License

MIT License
