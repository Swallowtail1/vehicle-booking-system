# Vehicle Booking Management System

## Instalasi Project
1. Clone Repository
```
git clone https://github.com/Swallowtail1/vehicle-booking-system.git
cd vehicle-booking-system
```
2. Install Dependency Laravel
```
composer install
```
3. Install Dependency Frontend
```
npm install
```
4. Salin File Environment
```
cp .env.example .env 
```
Jika menggunakan Windows PowerShell, dapat menggunakan perintah:
```
copy .env.example .env
```
5. Generate Application Key 
```
php artisan key:generate
```
6. Konfigurasi Database
Buat database baru di MySQL dengan nama:
```
vehicle_booking
```
Kemudian ubah konfigurasi database pada file .env:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=vehicle_booking
DB_USERNAME=root
DB_PASSWORD=
```
Sesuaikan DB_USERNAME dan DB_PASSWORD dengan konfigurasi MySQL masing-masing.
7. Jalankan Migration dan Seeder 
 ```
 php artisan migrate --seed
```
Jika ingin reset database dari awal:
```
php artisan migrate:fresh --seed
```
8. Jalankan Vite
```
npm run dev
```
9. Jalankan Server Laravel
Buka terminal baru, lalu jalankan:
```
php artisan serve
```
Akses aplikasi melalui browser:
```
http://127.0.0.1:8000
```
## Spesifikasi Teknologi

- PHP Version: 8.2.12
- Database: MySQL 8.4.3
- Framework: Laravel Framework 12.62.0
- Frontend: Blade Template
- CSS Framework: Tailwind CSS
- Chart: Chart.js
- Export Excel: Maatwebsite Excel
- Build Tool: Vite

## Akun Login
### Admin
```
Email: admin@example.com
Password: password
```
### Approver Level 1
```
Email: manager@example.com
Password: password
```
### Approver Level 2
```
Email: generalmanager@example.com
Password: password
```
## Alur Pemesanan Kendaraan

1. Admin login ke aplikasi.
2. Admin membuat pemesanan kendaraan.
3. Admin memilih kendaraan, driver, pemakai kendaraan, tanggal penggunaan, tujuan, keperluan, penggunaan BBM, approver level 1, dan approver level 2.
4. Setelah pemesanan dibuat, status booking menjadi `Pending Level 1`.
5. Approver level 1 login ke aplikasi.
6. Approver level 1 menyetujui atau menolak pemesanan.
7. Jika approver level 1 menyetujui, status booking berubah menjadi `Pending Level 2`.
8. Approver level 2 login ke aplikasi.
9. Approver level 2 menyetujui atau menolak pemesanan.
10. Jika approver level 2 menyetujui, status booking berubah menjadi `Approved`.
11. Setelah booking disetujui, status kendaraan menjadi `Digunakan` dan status driver menjadi `Bertugas`.
12. Setelah kendaraan selesai digunakan, admin menekan tombol `Selesai`.
13. Status booking berubah menjadi `Completed`, sedangkan kendaraan dan driver kembali menjadi `Tersedia`.

## Status Booking

Aplikasi memiliki beberapa status pemesanan:

- `pending_level_1`: Menunggu persetujuan approver level 1
- `pending_level_2`: Menunggu persetujuan approver level 2
- `approved`: Pemesanan telah disetujui
- `rejected`: Pemesanan ditolak
- `completed`: Penggunaan kendaraan telah selesai

## Panduan Penggunaan Aplikasi
### Login sebagai Admin
- Buka halaman login.
- Masukkan email dan password admin.
- Setelah login, admin akan diarahkan ke dashboard admin.
### Mengelola Kendaraan
- Masuk ke menu Kendaraan.
- Klik tombol Tambah Kendaraan.
- Isi data kendaraan seperti kode, nama kendaraan, nomor polisi, jenis kendaraan, kepemilikan, region, status, konsumsi BBM, dan jadwal service.
- Klik Simpan.
- Admin juga dapat melihat detail, mengubah, dan menghapus data kendaraan.
### Mengelola Driver
- Masuk ke menu Driver.
- Klik tombol Tambah Driver.
- Isi nama driver, nomor telepon, dan status driver.
- Klik Simpan.
- Admin juga dapat melihat detail, mengubah, dan menghapus data driver.
### Membuat Pemesanan Kendaraan
- Masuk ke menu Booking.
- Klik tombol Tambah Booking.
- Pilih kendaraan yang tersedia.
- Pilih driver yang tersedia.
- Isi nama pemakai kendaraan.
- Isi tujuan dan keperluan pemakaian.
- Isi tanggal mulai dan tanggal selesai penggunaan.
- Isi estimasi penggunaan BBM.
- Pilih approver level 1.
- Pilih approver level 2.
- Klik Simpan.
- Status booking akan menjadi Pending Level 1.
### Approval Level 1
- Login sebagai approver level 1.
- Masuk ke menu Approval.
- Pilih booking yang perlu disetujui.
- Klik Approve untuk menyetujui atau Reject untuk menolak.
- Jika disetujui, status booking berubah menjadi Pending Level 2.
### Approval Level 2
- Login sebagai approver level 2.
- Masuk ke menu Approval.
- Pilih booking yang perlu disetujui.
- Klik Approve untuk menyetujui atau Reject untuk menolak.
- Jika disetujui, status booking berubah menjadi Approved.
### Menyelesaikan Penggunaan Kendaraan
- Login sebagai admin.
- Masuk ke menu Booking.
- Cari booking dengan status Approved.
- Klik tombol Selesai.
- Sistem akan mengubah status booking menjadi Completed.
- Status kendaraan akan kembali menjadi Tersedia.
- Status driver akan kembali menjadi Tersedia.
### Melihat Dashboard
- Login sebagai admin.
- Masuk ke menu Dashboard.
- Admin dapat melihat ringkasan data pemesanan, kendaraan, driver, pending approval, booking disetujui, booking ditolak, booking selesai, serta grafik pemakaian kendaraan.
### Export Laporan Excel
- Login sebagai admin.
- Masuk ke menu Laporan.
- Pilih filter tanggal mulai, tanggal selesai, atau status booking jika diperlukan.
- Klik tombol Filter.
- Klik tombol Export Excel.
- File laporan akan otomatis terunduh dalam format .xlsx.
### Melihat Log Aplikasi
- Login sebagai admin.
- Masuk ke menu Log.
- Admin dapat melihat riwayat aktivitas aplikasi, seperti pembuatan booking, approval, reject, export laporan, dan penyelesaian penggunaan kendaraan.
## Struktur Database

Tabel utama yang digunakan dalam aplikasi:
```
users
vehicles
drivers
vehicle_bookings
booking_approvals
app_logs
```
