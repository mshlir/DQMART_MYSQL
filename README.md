# DQMART OMI — Website Pengelolaan Produk & Artikel

Website katalog produk **DQMART OMI Mitra Indogrosir** berbasis Laravel 12.

---

## 🔑 Akun Default (Seeder)

| Role      | Email                                               | Password    |
| --------- | --------------------------------------------------- | ----------- |
| Admin     | [admin@dqmart.com](mailto:admin@dqmart.com)         | password123 |
| Pelanggan | [pelanggan@dqmart.com](mailto:pelanggan@dqmart.com) | password123 |

---

## 🚀 Langkah Instalasi (Lokal - Laragon / XAMPP)

```bash
# 1. Install dependency
composer install

# 2. Setup environment
cp .env.example .env
php artisan key:generate

# 3. Setting database (MySQL lokal)
# edit .env:
# DB_DATABASE=dqmart_omi
# DB_USERNAME=root
# DB_PASSWORD=

# 4. Gunakan config aman (WAJIB)
# di .env:
SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync

# 5. Migrasi & seeder
php artisan migrate
php artisan db:seed

# 6. Fix storage (kalau belum ada folder)
mkdir storage/framework/views
mkdir storage/framework/cache
mkdir storage/framework/sessions
mkdir bootstrap/cache

# 7. Clear & optimize
php artisan optimize:clear

# 8. Jalankan server
php artisan serve
```

---

## 🌐 Akses Website

- http://localhost:8000
- Admin: http://localhost:8000/admin/dashboard

---

## 📌 Catatan Penting

- Project ini default **pakai MySQL lokal**
- Tidak perlu Supabase untuk development
- Pastikan folder berikut ada:
    - `storage/framework/views`
    - `storage/framework/cache`
    - `storage/framework/sessions`

---

## ⚙️ Upgrade ke Supabase (Opsional)

Kalau project sudah stabil, baru ganti `.env`:

```env
DB_CONNECTION=pgsql
DB_HOST=db.xxxx.supabase.co
DB_PORT=5432
DB_DATABASE=postgres
DB_USERNAME=postgres
DB_PASSWORD=your-password
DB_SSLMODE=require
```

Lalu jalankan ulang:

```bash
php artisan migrate:fresh --seed
```

---

## 🧱 Tech Stack

- Laravel 12 (PHP 8.2)
- MySQL (Development)
- Supabase PostgreSQL (Production)
- Blade + Tailwind CSS
