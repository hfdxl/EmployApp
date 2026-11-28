# 👥 EmployApp — Employee & Attendance Management System

[![Laravel](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=flat&logo=laravel)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.3+-777BB4?style=flat&logo=php)](https://php.net)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-4.0-38B2AC?style=flat&logo=tailwind-css)](https://tailwindcss.com)
[![License](https://img.shields.io/badge/License-MIT-green.svg)](https://opensource.org/licenses/MIT)

A modern, web-based employee and attendance management application built with Laravel and Tailwind CSS. This system streamlines employee record keeping, attendance tracking, leave requests, and administrative approval workflows.

## ✨ Features

### 📊 Interactive Dashboard & Monitoring
- **Real-time Stat Cards**: Ringkasan cepat total karyawan, karyawan hadir hari ini, izin/sakit yang sedang berlangsung, serta total pengajuan pending.
- **Visual Chart Kehadiran**: Grafik batang riwayat kehadiran (hadir & izin/sakit) selama 7 hari terakhir.
- **Monthly Summary**: Rekapitulasi bulanan status absensi (hadir, izin, sakit, disetujui, ditolak) dan persentase komposisi gender.
- **Recent Activities**: Tabel ringkas 5 data absensi terbaru dan 5 karyawan yang baru terdaftar.

### 🧑‍💼 Employee Management (Manajemen Karyawan)
- **Full CRUD Operations**: Tambah, lihat detail, perbarui, dan hapus data identitas karyawan.
- **Comprehensive Fields**: Pengelolaan NIK (16 digit), nama, jenis kelamin, tempat & tanggal lahir, alamat, no. HP, dan email.
- **Profile Photo Upload**: Dukungan unggah dan pratinjau foto profil karyawan (JPG/PNG).
- **Export Data**: Ekspor seluruh basis data karyawan ke format **Excel (.xlsx)** dan **CSV**.

### ⏱️ Attendance & Leave Tracking (Absensi & Izin)
- **Check-in Kehadiran**: Pencatatan kehadiran harian karyawan.
- **Pengajuan Izin & Sakit**: Formulir pengajuan izin dengan pemilihan rentang tanggal dan input alasan ketidakhadiran.
- **Medical & Document Attachment**: Dukungan unggah berkas surat dokter atau dokumen bukti dalam format PDF.
- **Approval Workflow**: Sistem persetujuan oleh Admin (Status: *Pending*, *Disetujui*, atau *Ditolak*).

### 📱 UI & User Experience
- **Responsive Interface**: Tampilan bersih dan adaptif di desktop maupun perangkat seluler dengan Tailwind CSS.
- **Modal Dialogs & Toast Notifications**: Pengalaman pengguna interaktif tanpa reload penuh.

## 🛠️ Technology Stack

### Backend
- **Framework**: Laravel 12.x
- **Language**: PHP 8.3+
- **Database**: MySQL (dapat disesuaikan ke SQLite/PostgreSQL)
- **Excel/CSV Export**: Maatwebsite Excel

### Frontend
- **CSS Framework**: Tailwind CSS 4.x
- **Build Tool**: Vite 8.x
- **Architecture**: Blade Templating

## 📋 Prerequisites

Pastikan perangkat Anda telah terpasang:
- **PHP** >= 8.3
- **Composer** >= 2.x
- **Node.js** >= 18.x dan **NPM**
- **Database**: MySQL >= 5.7 atau MariaDB
- Server lokal aktif (seperti Homebrew MySQL, XAMPP, atau Laravel Herd)

## 🚀 Installation & Setup

### 1. Clone the Repository
```bash
git clone https://github.com/username/EmployApp.git
cd EmployApp
```

### 2. Install PHP Dependencies
```bash
composer install
```

### 3. Install JavaScript Dependencies
```bash
npm install
```

### 4. Environment Configuration
Salin template environment dan buat kunci enkripsi aplikasi:
```bash
cp .env.example .env
php artisan key:generate
```

### 5. Database Configuration
Buka file `.env` dan sesuaikan koneksi database Anda:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=employ_app
DB_USERNAME=root
DB_PASSWORD=
```

### 6. Run Migrations & Seeders
Jalankan migrasi untuk membuat tabel, dan seeder untuk data awal testing:
```bash
php artisan migrate
php artisan db:seed
```

### 7. Storage Symlink
Buat symbolic link untuk menghubungkan folder penyimpanan foto karyawan & lampiran absensi:
```bash
php artisan storage:link
```

### 8. Build Frontend Assets
Kompilasi asset antarmuka:
```bash
npm run build
```
*(Atau gunakan `npm run dev` jika ingin menjalankan asset watcher untuk development).*

### 9. Start the Application
Jalankan server lokal Laravel:
```bash
php artisan serve
```

Aplikasi sekarang dapat diakses melalui browser di: **`http://localhost:8000`**

## 💻 Usage

### Manajemen Karyawan
1. Masuk ke menu **Karyawan** di bilah navigasi samping.
2. Klik tombol **Tambah Karyawan** untuk memasukkan data baru beserta foto.
3. Gunakan tombol **Export Excel** atau **Export CSV** untuk mengunduh rekapitulasi data.

### Pencatatan Absensi
1. Buka menu **Absensi**.
2. Pilih jenis absensi:
   - **Hadir**: Mencatat kehadiran aktif hari ini.
   - **Izin / Sakit**: Masukkan rentang tanggal, alasan, dan unggah dokumen surat dokter (PDF).
3. Admin dapat menyetujui (*Approve*) atau menolak (*Reject*) pengajuan yang berstatus *Pending*.

## 📁 Project Structure

```
EmployApp/
├── app/
│   ├── Exports/               # Export logic (KaryawanExport)
│   ├── Http/Controllers/      # Application controllers (Absensi, Karyawan, Home)
│   ├── Models/                # Eloquent models (Karyawan, Absensi, User)
│   └── Services/              # Business logic (DashboardService, AbsensiService, dll)
├── database/
│   ├── migrations/            # Skema migrasi database
│   └── seeders/               # Data seeder
├── public/                    # Compiled assets & public entry
├── resources/
│   ├── css/ & js/             # Source styles & scripts
│   └── views/admin/           # Blade templates (Dashboard, Karyawan, Absensi)
├── routes/
│   ├── web.php                # Rute beranda & absensi
│   └── admin.php              # Rute manajemen karyawan & approval
├── composer.json              # PHP dependencies
└── package.json               # Frontend dependencies
```

## 🧪 Testing

Jalankan pengujian unit dan fitur:
```bash
php artisan test
```

## 📝 License

Project ini dilisensikan di bawah [MIT License](LICENSE).
