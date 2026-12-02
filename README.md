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

---

# Fitur

Berikut adalah dokumentasi visual antarmuka aplikasi **SIP-PASAR** berdasarkan peran pengguna dan alur layanan yang tersedia.

### A. Halaman Umum

Halaman umum dapat diakses oleh seluruh calon pengguna sebelum masuk ke dalam sistem, meliputi halaman beranda informasi layanan pasar rakyat serta halaman pendaftaran akun baru untuk Pedagang dan Pengunjung.

<table>
  <tr>
    <td align="center" width="50%" valign="top">
      <img src="./zimage/1.HalamanBeranda.png" alt="Halaman Beranda SIP-PASAR" width="100%" />
      <br />
      <strong>1. Halaman Beranda</strong><br />
      <sub>Menampilkan informasi utama SIP-PASAR, alur layanan pasar rakyat, serta akses menuju halaman masuk dan pendaftaran akun.</sub>
    </td>
    <td align="center" width="50%" valign="top">
      <img src="./zimage/2.HalamanPendaftaranAkunBaru.png" alt="Halaman Pendaftaran Akun Baru" width="100%" />
      <br />
      <strong>2. Halaman Pendaftaran Akun Baru</strong><br />
      <sub>Formulir registrasi untuk mendaftar sebagai Pedagang atau Pengunjung, dilengkapi pilihan jenis akun dan tombol lihat kata sandi.</sub>
    </td>
  </tr>
</table>

### B. Administrator

Panel Administrator menyediakan fitur pengelolaan menyeluruh mulai dari ringkasan dasbor, verifikasi akun pengguna, pengelolaan pengaduan beserta video dokumentasi, pengelolaan tagihan dan pengaturan pembayaran, kategori, jenis kendala, pengumuman, hingga log aktivitas administrator.

<table>
  <tr>
    <td align="center" width="50%" valign="top">
      <img src="./zimage/3.DashboardAdmin.png" alt="Dashboard Administrator" width="100%" />
      <br />
      <strong>3. Dashboard Administrator</strong><br />
      <sub>Menampilkan ringkasan jumlah pengaduan, ringkasan pembayaran tagihan, serta daftar pengaduan terbaru yang masuk.</sub>
    </td>
    <td align="center" width="50%" valign="top">
      <img src="./zimage/4.HalamanVerifikasiAkun(Admin).png" alt="Verifikasi Akun Pengguna Admin" width="100%" />
      <br />
      <strong>4. Verifikasi Akun Pengguna</strong><br />
      <sub>Daftar akun Pedagang dan Pengunjung yang mendaftar, dilengkapi pencarian, filter status verifikasi, dan pagination.</sub>
    </td>
  </tr>
  <tr>
    <td align="center" width="50%" valign="top">
      <img src="./zimage/5.HalamanRincianVerifikasiAkun(Admin).png" alt="Rincian Verifikasi Akun Admin" width="100%" />
      <br />
      <strong>5. Rincian Verifikasi Akun</strong><br />
      <sub>Menampilkan data lengkap pendaftar beserta tombol Verifikasi atau Tolak untuk menentukan status keaktifan akun.</sub>
    </td>
    <td align="center" width="50%" valign="top">
      <img src="./zimage/6.HalamanPengaduan(Admin).png" alt="Manajemen Pengaduan Admin" width="100%" />
      <br />
      <strong>6. Manajemen Pengaduan</strong><br />
      <sub>Daftar seluruh pengaduan pengguna dengan pencarian, filter status serta kategori, pagination, dan akses ke rincian pengaduan.</sub>
    </td>
  </tr>
  <tr>
    <td align="center" width="50%" valign="top">
      <img src="./zimage/7.RincianPengaduan(Admin).png" alt="Rincian Pengaduan dan Video Dokumentasi Admin" width="100%" />
      <br />
      <strong>7. Rincian Pengaduan dan Dokumentasi</strong><br />
      <sub>Menampilkan detail pelapor, lokasi, kronologi, pemutar video dokumentasi pengaduan, serta panel keputusan Terima atau Tolak.</sub>
    </td>
    <td align="center" width="50%" valign="top">
      <img src="./zimage/8.DaftarTagihanPedagang(Admin).png" alt="Daftar Tagihan Pedagang Admin" width="100%" />
      <br />
      <strong>8. Pengelolaan Tagihan Pedagang</strong><br />
      <sub>Daftar tagihan layanan kebersihan untuk pedagang, dilengkapi filter pasar, periode, status, pencarian, dan tombol buat tagihan baru.</sub>
    </td>
  </tr>
  <tr>
    <td align="center" width="50%" valign="top">
      <img src="./zimage/9.RincianDaftarTagihan(Admin).png" alt="Rincian Daftar Tagihan Admin" width="100%" />
      <br />
      <strong>9. Rincian Tagihan</strong><br />
      <sub>Menampilkan informasi tagihan, status pembayaran, bukti transfer yang diunggah pedagang, serta aksi verifikasi atau penolakan.</sub>
    </td>
    <td align="center" width="50%" valign="top">
      <img src="./zimage/10.PengaturanPembayaran(Admin).png" alt="Pengaturan Pembayaran Admin" width="100%" />
      <br />
      <strong>10. Pengaturan Pembayaran</strong><br />
      <sub>Mengelola informasi rekening tujuan simulasi, petunjuk pembayaran untuk pedagang, serta tarif dan periode penagihan.</sub>
    </td>
  </tr>
  <tr>
    <td align="center" width="50%" valign="top">
      <img src="./zimage/11.Kategori(Admin).png" alt="Manajemen Kategori Pengaduan Admin" width="100%" />
      <br />
      <strong>11. Pengelolaan Kategori Pengaduan</strong><br />
      <sub>Mengelola daftar kategori pengaduan, status aktif, serta ketentuan kewajiban pembayaran pada masing-masing kategori.</sub>
    </td>
    <td align="center" width="50%" valign="top">
      <img src="./zimage/12.JenisKendala(Admin).png" alt="Manajemen Jenis Kendala Admin" width="100%" />
      <br />
      <strong>12. Pengelolaan Jenis Kendala</strong><br />
      <sub>Mengelola daftar jenis kendala yang terhubung dengan setiap kategori pengaduan beserta slug dan status aktifnya.</sub>
    </td>
  </tr>
  <tr>
    <td align="center" width="50%" valign="top">
      <img src="./zimage/13.Pengumuman(Admin).png" alt="Manajemen Pengumuman Admin" width="100%" />
      <br />
      <strong>13. Pengelolaan Pengumuman</strong><br />
      <sub>Mengelola pengumuman resmi pasar mulai dari pembuatan, pembaruan, hingga penghapusan pengumuman bagi pengguna.</sub>
    </td>
    <td align="center" width="50%" valign="top">
      <img src="./zimage/14.LogAktivitas(Admin).png" alt="Log Aktivitas Administrator" width="100%" />
      <br />
      <strong>14. Log Aktivitas Administrator</strong><br />
      <sub>Mencatat riwayat tindakan administrator secara otomatis dengan label aksi berbahasa Indonesia, filter tanggal, pencarian, dan pagination.</sub>
    </td>
  </tr>
</table>

### C. Pedagang

Akun Pedagang dapat mengakses dasbor ringkasan, melihat daftar dan mengajukan pengaduan baru beserta video dokumentasi, memantau serta membayar tagihan layanan kebersihan, dan mengelola profil lapak/kios.

<table>
  <tr>
    <td align="center" width="50%" valign="top">
      <img src="./zimage/15.DashboarPedagang.png" alt="Dashboard Pedagang" width="100%" />
      <br />
      <strong>15. Dashboard Pedagang</strong><br />
      <sub>Menampilkan akses cepat pembuatan pengaduan, daftar pengaduan saya, serta pengumuman resmi terbaru dari pengelola pasar.</sub>
    </td>
    <td align="center" width="50%" valign="top">
      <img src="./zimage/16.HalamanPengaduanPedagang.png" alt="Daftar Pengaduan Pedagang" width="100%" />
      <br />
      <strong>16. Daftar Pengaduan Pedagang</strong><br />
      <sub>Menampilkan riwayat pengaduan yang pernah dikirimkan oleh pedagang beserta status keputusan dan tautan rincian.</sub>
    </td>
  </tr>
  <tr>
    <td align="center" width="50%" valign="top">
      <img src="./zimage/17.FormPengaduanPedagang.png" alt="Formulir Pengajuan Pengaduan Pedagang" width="100%" />
      <br />
      <strong>17. Formulir Pengajuan Pengaduan</strong><br />
      <sub>Formulir untuk menyampaikan pengaduan lengkap dengan kategori, pasar tujuan, lokasi kios, kronologi, dan unggah video dokumentasi.</sub>
    </td>
    <td align="center" width="50%" valign="top">
      <img src="./zimage/18.PembayaranPedagang.png" alt="Pembayaran Tagihan dan Riwayat Pembayaran Pedagang" width="100%" />
      <br />
      <strong>18. Pembayaran Tagihan &amp; Riwayat Pembayaran</strong><br />
      <sub>Menampilkan daftar tagihan kebersihan dalam tabel ringkas, filter status/pasar/periode, serta tombol Bayar dan Lihat Rincian.</sub>
    </td>
  </tr>
  <tr>
    <td colspan="2" align="center" valign="top">
      <img src="./zimage/19.ProfilPedagang.png" alt="Profil Pedagang" width="50%" />
      <br />
      <strong>19. Profil Pedagang</strong><br />
      <sub>Halaman untuk memperbarui data pribadi, informasi kios/lapak dan zona pasar, serta pengaturan kata sandi akun pedagang.</sub>
    </td>
  </tr>
</table>

### D. Pengunjung

Akun Pengunjung dapat melihat informasi pengumuman pada dasbor, mengajukan serta memantau daftar pengaduan terkait kondisi pasar, dan memperbarui profil pribadi.

<table>
  <tr>
    <td align="center" width="50%" valign="top">
      <img src="./zimage/20.DashboardPengunjung.png" alt="Dashboard Pengunjung" width="100%" />
      <br />
      <strong>20. Dashboard Pengunjung</strong><br />
      <sub>Menampilkan ringkasan pengaduan milik pengunjung, tombol cepat buat pengaduan, dan daftar pengumuman pasar terbaru.</sub>
    </td>
    <td align="center" width="50%" valign="top">
      <img src="./zimage/21.HalamanPengaduanPengunjung.png" alt="Daftar Pengaduan Pengunjung" width="100%" />
      <br />
      <strong>21. Daftar Pengaduan Pengunjung</strong><br />
      <sub>Menampilkan daftar pengaduan yang diajukan pengunjung lengkap dengan kategori, pasar tujuan, tanggal, status, dan rincian.</sub>
    </td>
  </tr>
  <tr>
    <td colspan="2" align="center" valign="top">
      <img src="./zimage/22.ProfilPengunjung.png" alt="Profil Pengunjung" width="50%" />
      <br />
      <strong>22. Profil Pengunjung</strong><br />
      <sub>Halaman pengaturan akun pengunjung untuk memperbarui nama, email, nomor telepon, alamat, serta kata sandi.</sub>
    </td>
  </tr>
</table>

## Alur Kerja Sistem SIP-PASAR

<h3 align="center">Alur Kerja Sistem SIP-PASAR</h3>

<p align="center">
  <img
    src="./zimage/AlurKerjaSIP-PASAR.png"
    alt="Alur Kerja Sistem SIP-PASAR"
    width="850"
  />
</p>

**1. Admin**
Admin memiliki akses penuh untuk mengelola:
- Dashboard
- Verifikasi Akun
- Pengaduan
- Daftar Tagihan
- Pengaturan Pembayaran
- Kategori
- Jenis Kendala
- Pengumuman
- Log Aktivitas

**2. Pedagang**
Pedagang dapat:
- Login ke aplikasi.
- Membuat pengaduan.
- Melihat dan memantau pengaduan.
- Melihat daftar tagihan.
- Melakukan pembayaran.
- Melihat riwayat pembayaran.

**3. Pengunjung Pasar**
Pengunjung pasar dapat:
- Login ke aplikasi.
- Membuat pengaduan.

## Struktur Proyek

```text
sip-pasar/
├── app/                                # Kode inti aplikasi Laravel
│   ├── Http/
│   │   ├── Controllers/                # Mengelola proses dan permintaan pengguna
│   │   │   ├── Admin/                  # Controller panel Administrator (verifikasi, pengaduan, tagihan, pengumuman, log)
│   │   │   ├── Auth/                   # Controller autentikasi (login, registrasi, lupa/reset kata sandi)
│   │   │   ├── User/                   # Controller fitur Pedagang dan Pengunjung
│   │   │   └── Controller.php          # Base controller utama
│   │   └── Middleware/                 # Mengatur pembatasan akses berdasarkan role, verifikasi akun, dan riwayat navigasi
│   ├── Models/                         # Mengelola model Eloquent dan relasi database
│   └── Providers/                      # Service provider aplikasi
├── bootstrap/                          # Berkas inisialisasi dan bootstrap framework Laravel
├── config/                             # Berkas konfigurasi aplikasi, autentikasi, database, dan penyimpanan
├── database/
│   ├── factories/                      # Factory untuk pembuatan data pengujian
│   ├── migrations/                     # Mendefinisikan struktur tabel database MySQL
│   └── seeders/                        # Mengisi data awal aplikasi (akun demo, kategori, pasar, pengaturan)
├── public/                             # Entry point publik (index.php) dan hasil build asset Vite
├── resources/
│   ├── css/                            # Mengatur tampilan aplikasi menggunakan Tailwind CSS v4 (app.css)
│   ├── js/                             # Menyimpan kode JavaScript aplikasi
│   └── views/                          # Menyimpan halaman antarmuka berbasis Blade
│       ├── admin/                      # Tampilan panel Administrator
│       ├── auth/                       # Tampilan halaman login, registrasi, dan pemulihan kata sandi
│       ├── layouts/                    # Template tata letak utama (app, admin, user)
│       └── user/                       # Tampilan halaman Pedagang dan Pengunjung
├── routes/
│   ├── console.php                     # Pengaturan perintah Artisan console
│   └── web.php                         # Mengatur alamat URL dan navigasi rute web aplikasi
├── storage/                            # Penyimpanan file lokal (video dokumentasi, bukti pembayaran), log, dan cache
├── tests/                              # Pengujian otomatis aplikasi (Feature & Unit tests)
│   ├── Feature/                        # Pengujian alur fitur aplikasi (SipPasarTest.php)
│   └── Unit/                           # Pengujian unit
├── zimage/                             # Menyimpan dokumentasi screenshot halaman dan alur kerja aplikasi
├── artisan                             # Antarmuka baris perintah (CLI) Laravel
├── composer.json                       # Daftar dependensi PHP dan skrip Composer
├── package.json                        # Daftar dependensi frontend (Tailwind CSS, Vite) dan skrip NPM
├── phpunit.xml                         # Konfigurasi pengujian PHPUnit
├── vite.config.js                      # Konfigurasi bundler asset frontend Vite dan plugin Tailwind CSS
└── README.md                           # Dokumentasi utama proyek SIP-PASAR
```

## Instalasi & Menjalankan Aplikasi

### 1. Clone Repository

```bash
git clone https://github.com/ChusnulBariya/LSPChusnulBariya.git
cd LSPPengaduan
```

### 2. Instal Dependensi

```bash
composer install
npm install
```

### 3. Konfigurasi Environment

Salin berkas `.env.example` menjadi `.env`:

```bash
cp .env.example .env
```

Sesuaikan konfigurasi database pada berkas `.env`:

```env
APP_NAME=SIP-PASAR
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sip_pasar
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Membuat Database MySQL

Buat database baru pada MySQL dengan nama `sip_pasar`:

```sql
CREATE DATABASE sip_pasar CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 5. Generate Application Key

```bash
php artisan key:generate
```

### 6. Migrasi Database

Jalankan migrasi beserta pengisian data awal (seeder):

```bash
php artisan migrate --seed
```

### 7. Menjalankan Aplikasi

Jalankan server pengembangan Laravel:

```bash
php artisan serve
```

Akses aplikasi melalui browser di `http://127.0.0.1:8000`.

### 8. Build Asset untuk Produksi

```bash
npm run build
```