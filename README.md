# TEMPFLIX

## Deskripsi Singkat Proyek
**TEMPFLIX** adalah aplikasi web *streaming* film dan *series* berbasis PHP dan MySQL/MariaDB (menggunakan koneksi MySQLi dan PDO) yang berjalan di lingkungan XAMPP maupun hosting berbasis Apache/cPanel. Aplikasi ini menyediakan autentikasi pengguna, pengaturan profil dan pembatasan usia tontonan, alur pembayaran membership melalui Midtrans, katalog serta pemutar video interaktif dengan riwayat tontonan dan komentar, serta panel admin.

## Teknologi yang Digunakan
- **Frontend**: HTML5, CSS3, JavaScript, dan CSS kustom tanpa framework frontend.
- **Backend**: PHP 8.0+.
- **Database**: MySQL atau MariaDB melalui MySQLi dan PDO.
- **Lingkungan Pengembangan**: XAMPP (Apache dan MySQL/MariaDB) serta dukungan deployment cPanel/Apache.
- **Pembayaran**: Midtrans Snap API untuk pengujian sandbox dan pembayaran production.
- **Keamanan**: Password hashing PHP, token CSRF, pembatasan percobaan login (*rate limiting*), validasi sesi, dan pembatasan akses berdasarkan usia serta status membership.

## Prasyarat
- XAMPP atau instalasi PHP/Apache/MySQL yang setara.
- PHP 8.0 atau lebih baru dengan ekstensi `mysqli`, `pdo_mysql`, `curl`, dan `openssl`.
- MariaDB/MySQL dan browser modern.
- Koneksi internet diperlukan untuk integrasi pembayaran Midtrans dan pengiriman email reset password via SMTP.

## Fitur-Fitur Utama
- **Autentikasi & Keamanan Akun (`login.php`, `register.php`, `logout.php`, `lupa-password.php`, `reset-password.php`)**: Pendaftaran akun baru, login dengan pembatasan percobaan gagal, *password hashing*, perlindungan CSRF, serta pemulihan sandi melalui pertanyaan keamanan dan token/email SMTP (`smtp-mailer.php`).
- **Membership & Pengecualian Admin (`membership.php`, `membership_helper.php`, `midtrans.php`, `midtrans-notification.php`)**: Mewajibkan pengguna biasa (`role = 'user'`) memiliki membership aktif untuk mengakses dashboard, sementara `role = 'admin'` dikecualikan agar dapat masuk langsung. Harga akun di bawah 18 tahun (termasuk usia 14–17) adalah Rp5.000/bulan atau Rp12.000/3 bulan; usia 18 tahun ke atas membayar Rp10.000/bulan atau Rp25.000/3 bulan.
- **Pengaturan Profil & Pembatasan Usia (`pengaturan-profil.php`, `age_gate.php`)**: Pengaturan avatar (preset atau unggah gambar), ubah username (`ganti-username.php`), ubah password (`ganti-password.php`), dan pertanyaan pemulihan. Umur mengikuti tahun lahir akun dan tidak dapat diedit; Mode Anak aktif otomatis untuk usia 13 tahun ke bawah. Rating 13+ dan 18+ berlaku untuk film maupun *series*; usia 1–17 dapat memutar konten 13+, sedangkan konten 18+ hanya tersedia mulai usia 18 tahun.
- **Katalog & Pemutar Video (`dashboard.php`, `player.php`, `stream.php`, `save-progress.php`, `record-view.php`, `watchlist-action.php`)**: Menampilkan *hero banner*, judul baru, *My List* per profil, *continue watching* untuk tontonan yang belum selesai, daftar *trending* berdasarkan jumlah pemutaran, pencarian judul/genre, katalog *series* dan *movies*, pilihan episode, pengaturan kecepatan dan resolusi 360p/720p/1080p, serta komentar.
- **Panel Admin (`admin-dashboard.php`)**: Mengelola data film dan *series* beserta *genre* dan file video, mengelola episode *series*, serta mengatur *role* atau menghapus akun pengguna.

## Struktur Kode
- **File halaman di direktori utama** (`index.php`, `login.php`, `dashboard.php`, `player.php`, `membership.php`, `pengaturan-profil.php`, `admin-dashboard.php`, dan lainnya) menjadi pintu masuk halaman yang menghubungkan proses dan tampilan.
- **`includes/`** berisi handler, pengambilan data, bootstrap halaman, dan pemrosesan aksi berdasarkan fungsi (seperti `admin-content-action.php`, `login-handler.php`, `membership-handler.php`, `player-handler.php`, serta `profile-password-action.php`).
- **`views/`** berisi susunan antarmuka dan potongan tampilan modular untuk halaman dashboard, player, profil, autentikasi, membership, dan panel admin.
- **`assets/`** berisi berkas statis lokal meliputi `css/`, `js/`, `fonts/` (font Lato dan Oswald), `posters/`, `backdrops/`, dan `avatars/`.
- **`Videos/`** menyimpan berkas video lokal (`dummy360.mp4`, `dummy720.mp4`, `dummy1080.mp4`) yang dilindungi aturan `.htaccess` dan diputar melalui `stream.php`.
- **Konfigurasi Server (`database.php`, `security.php`, `.htaccess`, `php.ini`, `.user.ini`)** mengatur koneksi database, kontrol keamanan aplikasi, dan aturan server web.

## Cara Menjalankan Website (Setup)
1. **Siapkan Folder Proyek**: Ekstrak dan simpan seluruh *source code* proyek di direktori web server lokal Anda (misalnya `C:\xampp\htdocs\TEMPFLIX_Web\`).
2. **Jalankan Server Lokal**: Buka **XAMPP Control Panel**, lalu jalankan **Apache** dan **MySQL** (MariaDB).
3. **Import & Migrasi Database**:
   - Buka `http://localhost/phpmyadmin` dan buat database bernama `streamflix`.
   - Import skema database (seperti `TEMPFLIX.sql` beserta pembaruan skema yang diperlukan seperti `database_deploy_hardening.sql`, `database_age_rating_update.sql`, dan `database_kids_content_update.sql` jika memigrasi database lama).
4. **Konfigurasi Lokal**:
   - Sesuaikan pengaturan koneksi di `database.php` untuk lingkungan XAMPP lokal.
   - Untuk fitur pengiriman email reset password via SMTP, atur environment variables `STREAMFLIX_GMAIL_ADDRESS`, `STREAMFLIX_GMAIL_APP_PASSWORD`, `STREAMFLIX_SMTP_HOST`, dan `STREAMFLIX_SMTP_PORT`.
5. **Konfigurasi Production**: Atur environment variables pada konfigurasi server (jangan simpan nilai rahasia di dalam repository):
   - `APP_ENV=production`
   - `TEMPFLIX_DB_HOST`, `TEMPFLIX_DB_NAME`, `TEMPFLIX_DB_USER`, `TEMPFLIX_DB_PASSWORD` (gunakan akun database khusus dengan hak akses minimum)
   - `TEMPFLIX_SECURE_COOKIES=true` dan `TEMPFLIX_RATE_LIMIT_KEY` (nilai acak rahasia yang stabil)
   - `TEMPFLIX_MAX_VIDEO_UPLOAD_BYTES` sesuai batas PHP/server dan kapasitas penyimpanan
   - `MIDTRANS_SERVER_KEY`, `MIDTRANS_CLIENT_KEY`, `MIDTRANS_SIGNATURE_SECRET_KEY`, dan `MIDTRANS_IS_PRODUCTION=false` untuk pengujian sandbox (ubah ke kredensial production dan `MIDTRANS_IS_PRODUCTION=true` saat siap live)
   - `STREAMFLIX_GMAIL_ADDRESS` dan `STREAMFLIX_GMAIL_APP_PASSWORD` (gunakan Google App Password, bukan sandi utama Gmail)
   - Atur URL notifikasi Midtrans menjadi `https://<domain>/midtrans-notification.php` dan pastikan domain sudah menggunakan HTTPS.
6. **Akun Admin**: Daftarkan akun melalui halaman `register.php`, lalu ubah kolom `role` menjadi `admin` secara manual melalui database (`phpMyAdmin`).
7. **Akses Aplikasi**: Kunjungi alamat root proyek di browser (misalnya `http://localhost/TEMPFLIX_Web/`). `index.php` akan otomatis mengarahkan pengguna sesuai status login dan membership.

## Catatan Deploy & Keamanan
- Pastikan modul `mod_rewrite` dan dukungan `.htaccess` aktif pada Apache agar aturan pembatasan akses folder internal (`includes/`, `views/`, `Videos/`) serta blokir file sensitif berjalan optimal.
- Gunakan file `.gitignore` untuk mencegah file bawaan hosting (`.well-known/`, `cgi-bin/`), konfigurasi server lokal (`php.ini`, `.user.ini`), maupun file kredensial privat ikut terunggah ke repository publik.
- Untuk deployment di cPanel yang tidak mendukung environment variables langsung pada UI, gunakan mekanisme `auto_prepend_file` di MultiPHP INI Editor yang mengarah ke file konfigurasi privat di luar `public_html`.
- Video lokal diputar melalui `stream.php` yang memverifikasi status login, membership aktif, dan batas usia sebelum mengirimkan aliran video (mendukung *HTTP Range*).

## Screenshot Tampilan Website
- **Halaman Login**:
  ![Halaman Login](docs/screenshots/login.png)
- **Halaman Dashboard**:
  ![Halaman Dashboard](docs/screenshots/dashboard.png)
- **Halaman Pemutar Video (`player.php`)**:
  ![Halaman Player](docs/screenshots/player.png)
- **Halaman Pengaturan Profil**:
  ![Pengaturan Profil](docs/screenshots/pengaturan-profil.png)
- **Panel Admin**:
  ![Panel Admin](docs/screenshots/admin-dashboard.png)