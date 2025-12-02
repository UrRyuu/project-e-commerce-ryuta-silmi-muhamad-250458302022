# The Final Khair - E-Commerce Platform

## 📝 Deskripsi Singkat

**The Final Khair** adalah platform e-commerce modern yang dibangun menggunakan Laravel 12 dan Livewire 3. Aplikasi ini menyediakan sistem toko online yang lengkap dengan fitur manajemen produk, keranjang belanja, checkout, dan integrasi pembayaran menggunakan Midtrans.

## ✨ Fitur Utama

### Untuk Pelanggan:
- 🛍️ **Katalog Produk** - Jelajahi produk dengan sistem kategori
- 🔍 **Pencarian & Filter** - Temukan produk dengan mudah
- 🛒 **Keranjang Belanja** - Kelola item belanja secara real-time
- 💳 **Checkout & Pembayaran** - Integrasi dengan Midtrans payment gateway
- 📦 **Riwayat Pesanan** - Lacak status pesanan Anda
- 👤 **Profil Pengguna** - Kelola informasi akun
- 📱 **Responsive Design** - UI yang optimal di semua perangkat

### Untuk Admin:
- 📊 **Dashboard Admin** - Monitoring statistik toko
- 📦 **Manajemen Produk** - CRUD produk dengan upload gambar
- 🏷️ **Manajemen Kategori** - Kelola kategori produk
- 📋 **Manajemen Pesanan** - Pantau dan kelola status pesanan
- 👥 **Manajemen Pengguna** - Kelola data pengguna
- 🎟️ **Manajemen Voucher** - Sistem voucher dan diskon

## 🛠️ Teknologi yang Digunakan

### Backend:
- **PHP 8.2** - Bahasa pemrograman
- **Laravel 12** - Framework PHP
- **Livewire 3.6** - Komponen reaktif untuk interaksi real-time
- **SQLite** - Database (dapat diubah ke MySQL/PostgreSQL)

### Frontend:
- **TailwindCSS 4.0** - Framework CSS
- **Vite 7.0** - Build tool & bundler
- **Axios** - HTTP client

### Integrasi & Library:
- **Midtrans Payment Gateway** - Sistem pembayaran
- **Intervention Image** - Image processing
- **Laravel Tinker** - REPL untuk debugging

### Development Tools:
- **Laravel Pint** - Code formatting
- **Pest PHP** - Testing framework
- **Concurrently** - Menjalankan multiple commands

## 📋 Requirements

- PHP >= 8.2
- Composer
- Node.js & NPM
- SQLite (atau MySQL/PostgreSQL)

## 🚀 Cara Instalasi

### 1. Clone Repository
```bash
git clone https://github.com/username/thefinalkhair.git
cd thefinalkhair
```

### 2. Install Dependencies
```bash
# Install PHP dependencies
composer install

# Install Node.js dependencies
npm install
```

### 3. Setup Environment
```bash
# Copy file .env
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 4. Konfigurasi Database
Edit file `.env` dan sesuaikan konfigurasi database:
```env
DB_CONNECTION=sqlite
# atau untuk MySQL
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=thefinalkhair
# DB_USERNAME=root
# DB_PASSWORD=
```

### 5. Konfigurasi Midtrans (Opsional)
Tambahkan kredensial Midtrans ke file `.env`:
```env
MIDTRANS_SERVER_KEY=your_server_key
MIDTRANS_CLIENT_KEY=your_client_key
MIDTRANS_IS_PRODUCTION=false
```

### 6. Migrasi Database
```bash
php artisan migrate
```

### 7. (Opsional) Seed Data
```bash
php artisan db:seed
```

### 8. Build Assets
```bash
npm run build
```

## 🎮 Cara Menjalankan Project

### Development Mode

#### Metode 1: Quick Start (Recommended)
Jalankan semua service sekaligus (Laravel server, queue, dan Vite):
```bash
composer run dev
```

#### Metode 2: Manual
Jalankan setiap service di terminal terpisah:

**Terminal 1 - Laravel Development Server:**
```bash
php artisan serve
```

**Terminal 2 - Vite Development Server:**
```bash
npm run dev
```

**Terminal 3 - Queue Worker (Opsional):**
```bash
php artisan queue:listen
```

### Production Mode

```bash
# Build production assets
npm run build

# Optimize Laravel
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Run with web server (Nginx/Apache)
# Atau gunakan Laravel Octane untuk performa lebih baik
```

## 🌐 Akses Aplikasi

Setelah menjalankan server, aplikasi dapat diakses di:
- **Frontend:** http://localhost:8000
- **Admin Panel:** http://localhost:8000/admin

### Default Login (Jika menggunakan seeder):
- **Email:** admin@example.com
- **Password:** password

## 📁 Struktur Project

```
thefinalkhair/
├── app/
│   ├── Http/           # Controllers & Middleware
│   ├── Livewire/       # Livewire Components
│   │   ├── Admin/      # Admin Panel Components
│   │   └── ...         # Public Components
│   ├── Models/         # Eloquent Models
│   └── Providers/      # Service Providers
├── database/
│   ├── migrations/     # Database Migrations
│   └── seeders/        # Database Seeders
├── public/             # Public Assets
├── resources/
│   ├── css/           # Styles
│   ├── js/            # JavaScript
│   └── views/         # Blade Templates
├── routes/            # Route Definitions
└── storage/           # File Storage
```

## 🧪 Testing

Jalankan test suite:
```bash
php artisan test
# atau
composer run test
```

## 📝 License

Project ini adalah open-source software berlisensi [MIT license](https://opensource.org/licenses/MIT).

## 👨‍💻 Author

**Ryuta Silmi Muhamad**
- NIM: 250458302022

## 🤝 Contributing

Kontribusi, issues, dan feature requests sangat diterima!

## 📞 Support

Jika Anda memiliki pertanyaan atau butuh bantuan, silakan buat [issue](https://github.com/username/thefinalkhair/issues) baru.

---

⭐ Jangan lupa untuk memberikan star jika project ini bermanfaat!
