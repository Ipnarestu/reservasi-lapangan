Aplikasi Reservasi Lapangan

Aplikasi berbasis web untuk reservasi lapangan (futsal, basket, bulutangkis, tenis, dll) menggunakan Laravel 11.

---

Fitur Utama

User / Pengunjung
- Login & Register - Autentikasi pengguna
- Lihat Lapangan - Cek daftar lapangan dan ketersediaan
- Booking Lapangan - Reservasi lapangan online
- Pembayaran - Konfirmasi pembayaran booking
- Riwayat Booking - Lihat riwayat reservasi
- Profil - Edit profil pengguna

Admin
- Dashboard Admin - Statistik reservasi
- Kelola Lapangan - CRUD lapangan (tambah, edit, hapus)
- Kelola Jadwal - Atur jadwal lapangan
- Kelola Booking - Verifikasi dan kelola reservasi
- Kelola User - Manajemen pengguna
- Kelola Pembayaran - Verifikasi pembayaran
- Laporan - Export laporan reservasi

---

Teknologi

Backend: Laravel 11
Frontend: Blade, Bootstrap 5, Tailwind CSS
Database: MySQL
Authentication: Laravel Breeze
Payment Gateway: Midtrans / Xendit (opsional)
Version Control: Git & GitHub

---

Struktur Project

reservasi-lapangan/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/
│   │   │   │   ├── DashboardController.php
│   │   │   │   ├── LapanganController.php
│   │   │   │   └── BookingController.php
│   │   │   ├── BookingController.php
│   │   │   ├── PaymentController.php
│   │   │   └── ProfileController.php
│   │   └── Middleware/
│   └── Models/
│       ├── User.php
│       ├── Lapangan.php
│       ├── Booking.php
│       └── Payment.php
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/
│   ├── views/
│   │   ├── admin/
│   │   ├── user/
│   │   └── layouts/
│   └── css/
├── routes/
│   ├── web.php
│   └── api.php
├── public/
├── .env
├── composer.json
└── README.md

---

Cara Menjalankan

1. Prasyarat

Pastikan Anda sudah menginstall:

PHP 8.1+
Composer
MySQL 5.7+
Node.js 16+ (opsional)

2. Clone Repository

git clone https://github.com/Ipnarestu/reservasi-lapangan.git
cd reservasi-lapangan

3. Install Dependencies

composer install
npm install

4. Setup Environment

cp .env.example .env
php artisan key:generate

5. Setup Database

Buat database di MySQL sesuai dengan keinginan Anda.

Update file .env sesuai dengan konfigurasi database Anda:

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database_anda
DB_USERNAME=username_anda
DB_PASSWORD=password_anda

Jalankan migrasi database:

php artisan migrate --seed

6. Jalankan Aplikasi

php artisan serve

Akses: http://localhost:8000

7. Compile Frontend (Opsional)

npm run dev
npm run build

---

Akun Default (Seeder)

Role: Admin
Email: admin@example.com
Password: password

Role: User
Email: user@example.com
Password: password

---

API Endpoints

Method: POST
Endpoint: /api/login
Deskripsi: Login user

Method: POST
Endpoint: /api/register
Deskripsi: Register user

Method: GET
Endpoint: /api/lapangan
Deskripsi: Daftar lapangan

Method: GET
Endpoint: /api/lapangan/{id}
Deskripsi: Detail lapangan

Method: POST
Endpoint: /api/booking
Deskripsi: Buat booking

Method: GET
Endpoint: /api/booking
Deskripsi: Riwayat booking

Method: PUT
Endpoint: /api/booking/{id}
Deskripsi: Update booking

Method: DELETE
Endpoint: /api/booking/{id}
Deskripsi: Batalkan booking

---

Troubleshooting

Class not found
composer dump-autoload

Key path not found
php artisan key:generate

Migration error
php artisan migrate:fresh --seed

Permission denied (Linux/Mac)
chmod -R 777 storage bootstrap/cache

---

Kontribusi

1. Fork repository
2. Buat branch baru (git checkout -b fitur-baru)
3. Commit perubahan (git commit -m 'Tambah fitur baru')
4. Push ke branch (git push origin fitur-baru)
5. Buat Pull Request

---

Author

Ipnarestu
GitHub: https://github.com/Ipnarestu

---

License

MIT License

---

Dibuat untuk memudahkan reservasi lapangan
