# SIP-PASAR (Sistem Informasi Pengaduan dan Pelayanan Pasar Rakyat)

SIP-PASAR adalah aplikasi web berbasis Laravel untuk menghubungkan pedagang dan pengunjung pasar dengan administrator pengelola pasar dalam hal pengaduan kondisi pasar, verifikasi bukti pembayaran retribusi, serta penyampaian pengumuman resmi.

## Teknologi yang Digunakan

- **Backend**: PHP 8.2+ & Laravel 12.x (Arsitektur MVC)
- **Database**: MySQL
- **Frontend UI**: Laravel Blade Template & Tailwind CSS v4 (Vite)
- **Frontend Interaction**: Vanilla JavaScript

## Fitur Utama
### PENGGUNA (Pedagang & Pengunjung)

Pengguna SIP-PASAR terdiri dari Pedagang dan Pengunjung yang dapat menggunakan layanan pengaduan serta memperoleh informasi terkait aktivitas pasar. Fitur utama yang tersedia meliputi:

1. **Autentikasi dan Registrasi**: Pengguna dapat membuat akun baru dengan memilih jenis akun sebagai Pedagang atau Pengunjung, mengisi data diri, serta melakukan login menggunakan email dan kata sandi. Akun yang baru didaftarkan memiliki status awal `pending` dan harus melalui proses verifikasi oleh Admin sebelum dapat digunakan.

2. **Dashboard Pengguna**: Menampilkan informasi pengguna yang sedang login, jenis akun, akses cepat untuk membuat pengaduan, daftar pengaduan terbaru, serta pengumuman terbaru yang diterbitkan oleh Admin.

3. **Manajemen Pengaduan**: Pengguna dapat membuat pengaduan baru, melihat daftar pengaduan yang pernah diajukan, dan membuka rincian setiap pengaduan. Formulir pengaduan menyediakan beberapa kolom, seperti kategori pengaduan, nama atau alamat pasar tujuan, detail lokasi atau blok kios, tanggal kejadian, kronologi pengaduan, serta unggah lampiran berupa foto atau dokumen pendukung.

4. **Form Pengaduan Dinamis (Progressive Disclosure)**: Formulir pengaduan menyesuaikan pilihan jenis kendala berdasarkan kategori yang dipilih menggunakan AJAX. Tersedia kolom keterangan tambahan apabila pengguna memilih opsi *Lainnya*, serta bagian unggah bukti pembayaran untuk kategori pengaduan yang memerlukan pembayaran.

5. **Pelacakan Pengaduan**: Pengguna dapat memantau perkembangan pengaduan yang telah dikirimkan melalui daftar dan rincian pengaduan. Informasi yang tersedia meliputi status pengaduan (`submitted`, `investigating`, `resolved`, dan `rejected`), catatan tindak lanjut dari Admin, serta fasilitas mengunduh lampiran pengaduan secara aman berdasarkan hak akses pengguna (anti-IDOR).

6. **Informasi dan Pengumuman**: Pengguna dapat melihat pengumuman resmi yang diterbitkan oleh Admin melalui dashboard, sehingga memperoleh informasi terbaru mengenai kegiatan, pelayanan, dan pemberitahuan terkait pasar.

7. **Pengaturan Profil**: Pengguna dapat melihat dan memperbarui informasi akun, seperti nama lengkap, nomor telepon, dan alamat. Untuk akun Pedagang, tersedia pula informasi lapak berupa lokasi atau alamat kios, nomor kios, dan zona pasar. Pengguna juga dapat mengelola kata sandi akun.

8. **Logout**: Pengguna dapat mengakhiri sesi login dan keluar dari aplikasi SIP-PASAR.

### FITUR KHUSUS PEDAGANG

Selain fitur umum yang tersedia bagi seluruh pengguna, Pedagang memiliki fitur tambahan berupa:

1. **Manajemen Pembayaran**: Pedagang dapat melihat daftar tagihan pembayaran layanan kebersihan pasar yang diterbitkan oleh Admin. Informasi tagihan mencakup nomor tagihan, jenis pembayaran, periode pembayaran, nominal tagihan, tanggal jatuh tempo, dan status pembayaran.

2. **Filter Tagihan**: Pedagang dapat menyaring daftar tagihan berdasarkan status pembayaran, pasar, dan periode tagihan untuk memudahkan pencarian informasi pembayaran.

3. **Rincian Tagihan**: Pedagang dapat melihat informasi lengkap mengenai tagihan yang diterima, termasuk nominal yang harus dibayarkan dan informasi pembayaran.

4. **Konfirmasi Pembayaran**: Pedagang dapat melakukan konfirmasi pembayaran dengan mengunggah bukti transfer untuk selanjutnya diperiksa dan diverifikasi oleh Admin.

5. **Riwayat Pembayaran**: Pedagang dapat melihat informasi pembayaran sebelumnya beserta status verifikasinya, sehingga dapat mengetahui pembayaran yang masih menunggu verifikasi maupun yang telah terverifikasi.

### PENGUNA PENGUNJUNG

Pengunjung memiliki akses terhadap fitur umum SIP-PASAR, yaitu registrasi dan login, dashboard pengguna, pembuatan pengaduan, pelacakan pengaduan, melihat pengumuman, pengaturan profil, dan logout.

Berbeda dengan Pedagang, akun Pengunjung tidak memiliki akses ke menu pembayaran dan pengelolaan tagihan layanan kebersihan pasar.

### ADMIN (Administrator)

Admin memiliki hak akses untuk mengelola dan mengawasi seluruh aktivitas pada sistem SIP-PASAR. Fitur yang tersedia meliputi:

1. **Dashboard Administrator**: Mengakses halaman utama panel administrator untuk mengelola sistem SIP-PASAR.

2. **Verifikasi Akun Pengguna**: Melihat daftar pendaftaran akun Pedagang dan Pengunjung, mencari serta memfilter pengguna berdasarkan status verifikasi, melihat rincian data pengguna, dan memberikan keputusan berupa menerima (verifikasi) atau menolak pendaftaran akun.

3. **Manajemen Pengaduan**: Melihat seluruh pengaduan yang masuk, mencari dan memfilter pengaduan berdasarkan status maupun kategori, melihat rincian pengaduan, serta menerima atau menolak pengaduan dengan memberikan catatan atau alasan keputusan.

4. **Manajemen Tagihan Pembayaran**: Membuat tagihan pembayaran layanan kebersihan pasar untuk pedagang terdaftar, melihat rincian tagihan, mencari dan memfilter tagihan berdasarkan nomor tagihan, nama pedagang, pasar, periode, dan status pembayaran, serta mengubah atau membatalkan tagihan yang belum dibayar.

5. **Verifikasi Pembayaran**: Memeriksa rincian tagihan dan bukti transfer yang dikirimkan oleh pedagang, kemudian memberikan keputusan berupa menerima atau menolak bukti pembayaran.

6. **Pengaturan Pembayaran**: Mengakses menu pengaturan pembayaran untuk mengelola konfigurasi pembayaran pada sistem.

7. **Manajemen Kategori Pengaduan**: Mengakses menu pengelolaan kategori yang digunakan dalam pengelompokan pengaduan.

8. **Manajemen Jenis Kendala**: Mengakses menu pengelolaan jenis kendala yang tersedia dalam sistem pengaduan.

9. **Manajemen Pengumuman**: Membuat pengumuman baru dengan mengisi judul dan isi pengumuman, melihat daftar pengumuman, mengubah informasi pengumuman, serta menghapus pengumuman yang telah dibuat untuk disampaikan kepada pengguna SIP-PASAR.

10. **Log Aktivitas**: Mengakses catatan aktivitas yang terdapat dalam sistem untuk membantu administrator memantau aktivitas aplikasi.

11. **Logout**: Mengakhiri sesi administrator dan keluar dari panel pengelolaan SIP-PASAR.

## Instalasi & Menjalankan Aplikasi

1. **Clone / Masuk ke Direktori Proyek**
   ```bash
   cd sip-pasar
   ```

2. **Install Dependensi PHP & Node.js**
   ```bash
   composer install
   npm install
   npm run build
   ```

3. **Konfigurasi Environment & Database**
   Pastikan MySQL berjalan dan buat database bernama `sip_pasar`:
   ```sql
   CREATE DATABASE sip_pasar CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
   Sesuaikan file `.env`:
   ```env
   APP_NAME=SIP-PASAR
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=sip_pasar
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Generate Key & Jalankan Migrasi + Seeder**
   ```bash
   php artisan key:generate
   php artisan migrate --seed
   ```

5. **Jalankan Server Lokal**
   ```bash
   php artisan serve
   ```
   Akses aplikasi melalui `http://127.0.0.1:8000`.

## Akun Demo (Pengujian Lokal)

| Role / Tipe | Email | Password | Status |
| :--- | :--- | :--- | :--- |
| Administrator | `admin@sip-pasar.test` | `password` | Verified |
| Pedagang | `pedagang@sip-pasar.test` | `password` | Verified |
| Pengunjung | `pengunjung@sip-pasar.test` | `password` | Verified |
| Pengguna Pending | `pending@sip-pasar.test` | `password` | Pending |

### STRUKTUR DIREKTORI UTAMA

Berikut merupakan struktur direktori utama pada project SIP-PASAR beserta fungsi dari masing-masing folder dan file penting:

- `app/Http/Controllers/` — Menangani logika aplikasi dan proses pengolahan data berdasarkan hak akses pengguna.
  - `Admin/` — Controller untuk pengelolaan sistem oleh administrator:
    - `ActivityLogController.php` — Mengelola dan menampilkan log aktivitas.
    - `AnnouncementController.php` — Mengelola pengumuman.
    - `BillController.php` — Mengelola pembuatan dan pengelolaan tagihan pembayaran.
    - `ComplaintCategoryController.php` — Mengelola kategori pengaduan.
    - `ComplaintController.php` — Mengelola dan memverifikasi pengaduan.
    - `ComplaintTypeController.php` — Mengelola jenis kendala pengaduan.
    - `DashboardController.php` — Menangani dashboard administrator.
    - `PaymentSettingController.php` — Mengelola pengaturan pembayaran.
    - `PaymentVerificationController.php` — Menangani verifikasi pembayaran.
    - `UserVerificationController.php` — Menangani verifikasi akun pengguna.
  - `Auth/` — Menangani proses autentikasi dan registrasi:
    - `ForgotPasswordController.php` — Menangani permintaan pemulihan kata sandi.
    - `LoginController.php` — Menangani proses login.
    - `RegisterController.php` — Menangani proses registrasi akun.
    - `ResetPasswordController.php` — Menangani proses pengaturan ulang kata sandi.
  - `User/` — Controller untuk fitur Pedagang dan Pengunjung:
    - `ComplaintController.php` — Menangani pembuatan dan pengelolaan pengaduan pengguna.
    - `DashboardController.php` — Menangani tampilan dashboard pengguna.
    - `PaymentController.php` — Menangani fitur pembayaran Pedagang.
    - `ProfileController.php` — Menangani pengelolaan profil pengguna.
  - `Controller.php` — Base controller yang digunakan oleh controller lainnya.

- `app/Http/Middleware/` — Menangani pembatasan akses dan keamanan aplikasi:
  - `PreventBackHistory.php` — Menangani pencegahan akses kembali ke halaman tertentu melalui riwayat browser.
  - `RoleMiddleware.php` — Membatasi akses berdasarkan peran pengguna.
  - `VerifiedAccount.php` — Memeriksa status verifikasi akun sebelum pengguna mengakses fitur tertentu.

- `app/Models/` — Berisi Eloquent Models untuk merepresentasikan data dan mengelola interaksi dengan database:
  - `ActivityLog.php` — Model log aktivitas.
  - `Announcement.php` — Model pengumuman.
  - `Complaint.php` — Model pengaduan.
  - `ComplaintCategory.php` — Model kategori pengaduan.
  - `ComplaintType.php` — Model jenis kendala.
  - `Market.php` — Model data pasar.
  - `Payment.php` — Model pembayaran dan tagihan.
  - `PaymentSetting.php` — Model pengaturan pembayaran.
  - `User.php` — Model data pengguna dan administrator.

- `database/factories/` — Berisi factory untuk pembuatan data pengujian:
  - `UserFactory.php` — Membuat data pengguna untuk kebutuhan pengujian dan seeding.

- `database/migrations/` — Berisi file migration untuk membuat, mengubah, dan mengelola struktur tabel database MySQL, termasuk tabel pengguna, kategori pengaduan, jenis kendala, pengaduan, pembayaran, pengumuman, log aktivitas, pasar, dan pengaturan pembayaran.

- `database/seeders/` — Berisi proses pengisian data awal database:
  - `DatabaseSeeder.php` — Menjalankan proses seeding data awal aplikasi.


## Menjalankan Pengujian

```bash
php artisan test
```
