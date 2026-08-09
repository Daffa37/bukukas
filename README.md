# 📒 Buku Kas Digital

Aplikasi pencatatan keuangan pribadi (digital cash book) berbasis **Laravel 11**, **Tailwind CSS**, dan **Supabase** (PostgreSQL) sebagai database utama.

## ✨ Fitur

**Pengguna**
- Registrasi & Login (Email/Password + Google Social Login)
- Lupa Password & Reset Password via email
- Dashboard kartu saldo (Total Pemasukan, Pengeluaran, Saldo Akhir)
- **Currency Switcher** — ganti mata uang tampilan (IDR, USD, EUR, SGD, MYR, JPY, AUD, GBP), semua nominal & grafik otomatis menyesuaikan
- 4 jenis grafik interaktif (Pie, Bar, Line, Doughnut) dengan tooltip hover & filter periode (7 Hari / 30 Hari / 3 Bulan / 1 Tahun)
- Riwayat transaksi terbaru di dashboard
- CRUD transaksi lengkap (nominal, kategori, tanggal, catatan)
- Kategori bawaan sistem + kategori custom user
- Filter transaksi (tanggal, kategori, tipe) & pencarian kata kunci
- Multi-wallet / multi-dompet
- Budgeting per kategori dengan indikator visual (hijau/kuning/merah)
- Ekspor laporan ke PDF & Excel (XLSX)
- Logout

**Panel Mandiri (Self-Service)**
- Lihat data diri (email, tanggal bergabung, statistik akun)
- Ubah password akun sendiri
- Hapus akun sendiri beserta seluruh data (cascade delete)
- Kelola kategori custom sendiri (create/edit/delete)
- Kelola dompet sendiri (create/delete dengan konfirmasi)
- Ekspor data pribadi ke CSV

---

## 🧱 Tech Stack

| Layer      | Teknologi                                   |
|------------|----------------------------------------------|
| Backend    | Laravel 11 (PHP 8.2+)                        |
| Frontend   | Blade + Tailwind CSS + Chart.js              |
| Database   | Supabase (PostgreSQL)                        |
| Auth       | Laravel Auth + Laravel Socialite (Google)    |
| Export     | barryvdh/laravel-dompdf, maatwebsite/excel   |

---

## 🚀 Panduan Instalasi

### 1. Prasyarat
Pastikan sudah terinstall di komputer Anda:
- PHP >= 8.2, ekstensi `pdo_pgsql` & `pgsql` aktif
- Composer
- Node.js >= 18 & NPM
- Akun [Supabase](https://supabase.com) (gratis)

### 2. Ekstrak & Install Dependency

```bash
# Ekstrak file zip, lalu masuk ke folder project
cd bukukas

# Install dependency PHP
composer install

# Install dependency JS
npm install

# Salin file environment
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 3. Setup Database di Supabase

1. Buat project baru di [supabase.com/dashboard](https://supabase.com/dashboard).
2. Buka **Project Settings → Database → Connection Parameters**.
3. Salin nilai berikut ke file `.env` Anda:

```env
DB_CONNECTION=pgsql
DB_HOST=aws-0-xxxxx.pooler.supabase.com     # Host dari Supabase
DB_PORT=5432                                 # 5432 (Session) atau 6543 (Transaction pooler)
DB_DATABASE=postgres
DB_USERNAME=postgres.xxxxxxxxxxxxxxxx        # Username dari Supabase
DB_PASSWORD=your-database-password           # Password saat membuat project
DB_SSLMODE=require
```

> 💡 **Tips**: Gunakan **Session Pooler** (port 5432) untuk development lokal, atau **Transaction Pooler** (port 6543) jika deploy ke platform serverless.

4. (Opsional) Isi juga kredensial berikut jika ingin memakai Supabase Storage/API di masa depan:

```env
SUPABASE_URL=https://xxxxxxxxxxxxxxxx.supabase.co
SUPABASE_ANON_KEY=your-anon-key
SUPABASE_SERVICE_KEY=your-service-role-key
```

Semua nilai ini bisa didapat dari **Project Settings → API**.

### 4. Jalankan Migration & Seeder

Perintah ini akan membuat seluruh tabel (users, wallets, categories, transactions, budgets, dst) langsung di database Supabase Anda, dan mengisi kategori bawaan sistem.

```bash
php artisan migrate --seed
```

Cek di **Supabase Dashboard → Table Editor** — tabel-tabel sudah otomatis muncul di sana. ✅

### 5. Setup Google Social Login (Opsional tapi disarankan)

1. Buka [Google Cloud Console → Credentials](https://console.cloud.google.com/apis/credentials).
2. Buat **OAuth 2.0 Client ID** tipe **Web application**.
3. Tambahkan Authorized redirect URI:
   ```
   http://localhost:8000/auth/google/callback
   ```
4. Salin Client ID & Client Secret ke `.env`:

```env
GOOGLE_CLIENT_ID=xxxxxxxxxx.apps.googleusercontent.com
GOOGLE_CLIENT_SECRET=xxxxxxxxxx
GOOGLE_REDIRECT_URI="${APP_URL}/auth/google/callback"
```

> Jika Anda skip langkah ini, aplikasi tetap berjalan normal dengan login email/password. Tombol "Masuk dengan Google" hanya akan gagal jika diklik tanpa kredensial ini.

### 6. Setup Email (untuk fitur Lupa Password)

Isi kredensial SMTP di `.env` (bisa pakai [Mailtrap](https://mailtrap.io) untuk testing lokal, atau SMTP provider seperti Gmail/SendGrid untuk production):

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your-username
MAIL_PASSWORD=your-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@bukukas.test"
```

### 7. Build Frontend & Jalankan Server

```bash
# Build asset Tailwind CSS + JS
npm run build

# (Untuk development dengan hot-reload, di terminal terpisah jalankan:)
npm run dev

# Jalankan Laravel development server
php artisan serve
```

Buka **http://localhost:8000** di browser. 🎉

---

## 📁 Struktur Project Penting

```
bukukas/
├── app/
│   ├── Http/Controllers/       # Semua controller (Dashboard, Transaction, Wallet, dst)
│   ├── Http/Controllers/Auth/  # Login, Register, Google OAuth, Reset Password
│   ├── Models/                 # User, Wallet, Category, Transaction, Budget
│   ├── Services/CurrencyService.php  # Logic konversi mata uang
│   └── Exports/                # Excel export class
├── config/currencies.php       # Daftar mata uang & kurs (edit di sini untuk update kurs)
├── database/migrations/        # Skema tabel Supabase
├── database/seeders/           # Kategori bawaan default
├── resources/views/            # Semua halaman Blade + Tailwind
└── routes/web.php              # Semua rute aplikasi
```

## 💱 Cara Update Kurs Mata Uang

Buka `config/currencies.php`. Semua nominal disimpan di database dalam **IDR (base currency)**, lalu dikonversi on-the-fly ke mata uang pilihan user memakai `rate` yang didefinisikan di file ini. Update angka `rate` secara berkala sesuai kurs terbaru, atau modifikasi `App\Services\CurrencyService` untuk mengambil kurs real-time dari API pihak ketiga (mis. exchangerate.host).

## 🔒 Keamanan & Data

- Setiap query transaksi/dompet/kategori selalu di-scope ke `user_id` yang sedang login — user tidak bisa mengakses data user lain.
- Hapus akun (self-delete) memakai `onDelete('cascade')` di migration, sehingga seluruh wallet, transaksi, dan kategori custom milik user ikut terhapus otomatis dari Supabase.
- Password di-hash memakai bcrypt (default Laravel).

## 🛠️ Troubleshooting

| Masalah | Solusi |
|---|---|
| `SQLSTATE[08006] could not connect to server` | Cek kembali `DB_HOST`, `DB_PORT`, `DB_PASSWORD` di `.env`, pastikan IP Anda tidak diblokir firewall Supabase |
| Halaman blank / error 500 | Jalankan `php artisan config:clear && php artisan cache:clear` |
| Tailwind style tidak muncul | Jalankan `npm run build` ulang, pastikan folder `public/build` sudah tergenerate |
| Google login gagal | Pastikan redirect URI di Google Console **persis sama** dengan `GOOGLE_REDIRECT_URI` di `.env` |
| Export PDF/Excel error | Pastikan sudah `composer install` (paket `barryvdh/laravel-dompdf` & `maatwebsite/excel` wajib ter-install) |

---

Dibuat dengan ❤️ menggunakan Laravel 11 + Tailwind CSS + Supabase.
