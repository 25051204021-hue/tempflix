# TEMPFLIX

## Deskripsi Singkat Proyek
**TEMPFLIX** adalah aplikasi web *streaming* film dan *series* berbasis PHP dan MySQL/MariaDB (menggunakan koneksi MySQLi dan PDO) yang berjalan di lingkungan XAMPP. Aplikasi ini menyediakan autentikasi pengguna, pengaturan profil dan pembatasan usia tontonan, alur pembayaran membership, katalog serta pemutar video interaktif dengan riwayat tontonan dan komentar, serta panel admin.

## Teknologi yang Digunakan
- **Frontend**: HTML5, CSS3, JavaScript, dan CSS kustom tanpa framework frontend.
- **Backend**: PHP 8.0+.
- **Database**: MySQL atau MariaDB melalui MySQLi dan PDO.
- **Lingkungan Pengembangan**: XAMPP (Apache dan MySQL/MariaDB).
- **Pembayaran**: Midtrans Snap untuk pengujian sandbox dan pembayaran production.
- **Keamanan**: Password hashing PHP, token CSRF, pembatasan percobaan login, validasi sesi, dan pembatasan akses berdasarkan usia serta membership.

## Prasyarat
- XAMPP atau instalasi PHP/Apache/MySQL yang setara.
- PHP 8.0 atau lebih baru dengan ekstensi `mysqli`, `pdo_mysql`, `curl`, dan `openssl`.
- MariaDB/MySQL dan browser modern.
- Koneksi internet hanya diperlukan untuk fitur Midtrans dan pengiriman email reset password.

## Fitur-Fitur Utama
- **Autentikasi & Keamanan Akun (`login.php`, `register.php`, `logout.php`)**: Pendaftaran akun baru, login dengan pembatasan percobaan gagal, *password hashing*, perlindungan CSRF, serta pertanyaan pemulihan akun.
- **Membership & Pengecualian Admin (`membership.php`, `membership_helper.php`)**: Mewajibkan pengguna biasa (`role = 'user'`) memiliki membership aktif untuk mengakses dashboard, sementara `role = 'admin'` dikecualikan agar dapat masuk langsung. Harga akun di bawah 18 tahun (termasuk usia 14-17) adalah Rp5.000/bulan atau Rp12.000/3 bulan; usia 18 tahun ke atas membayar Rp10.000/bulan atau Rp25.000/3 bulan.
- **Pengaturan Profil & Pembatasan Usia (`pengaturan-profil.php`, `age_gate.php`)**: Pengaturan avatar (preset atau unggah gambar), ubah username, ubah password, dan pertanyaan pemulihan. Umur mengikuti tahun lahir akun dan tidak dapat diedit; Mode Anak aktif otomatis untuk usia 13 tahun ke bawah. Rating 13+ dan 18+ berlaku untuk film maupun series; usia 1-17 dapat memutar konten 13+, sedangkan konten 18+ hanya tersedia mulai usia 18 tahun.
- **Katalog & Pemutar Video (`dashboard.php`, `player.php`)**: Menampilkan *hero banner*, judul baru, *My List* per profil, *continue watching* untuk tontonan yang belum selesai, daftar *trending* berdasarkan jumlah pemutaran, pencarian judul/genre, katalog *series* dan *movies*, pilihan episode, pengaturan kecepatan dan resolusi 360p/720p/1080p, serta komentar.
- **Panel Admin (`admin-dashboard.php`)**: Mengelola data film dan *series* beserta *genre* dan file video, mengelola episode *series*, serta mengatur *role* atau menghapus akun pengguna.

## Struktur Kode
- **File halaman di direktori utama** (`login.php`, `dashboard.php`, `player.php`, dan lainnya) menjadi pintu masuk halaman; file ini menghubungkan proses dan tampilan.
- **`includes/`** berisi handler, pengambilan data, dan proses berdasarkan fungsi. Contohnya `admin-content-action.php` menangani penyimpanan konten, sedangkan `profile-password-action.php` menangani perubahan sandi.
- **`views/`** berisi susunan halaman dan potongan tampilan. Halaman panjang seperti dashboard, player, profil, dan panel admin dibagi lagi per bagian.
- **`assets/css/`, `assets/js/`, dan `assets/fonts/`** berisi stylesheet, interaksi browser, dan font Lato/Oswald yang disimpan lokal.
- **File SQL** berisi skema awal dan pembaruan struktur database; **`Videos/`** menyimpan video lokal.

## Cara Menjalankan Website (Setup)
1. **Siapkan Folder Proyek**: Simpan seluruh *source code* proyek di direktori `C:\xampp\htdocs\TEMPFLIX\TEMPFLIX\`.
2. **Jalankan Server Lokal**: Buka **XAMPP Control Panel**, lalu jalankan **Apache** dan **MySQL** (MariaDB).
3. **Import & Migrasi Database**:
   - Buka `http://localhost/phpmyadmin` dan buat database bernama `streamflix`.
   - Untuk database baru, import skema dari `TEMPFLIX.sql`. Dump ini tidak berisi akun, transaksi, atau konten contoh.
   - Untuk database lama, jalankan migrasi yang belum diterapkan satu kali. `database_deploy_hardening.sql` menambah pembatasan login dan indeks unik; periksa serta rapikan username/email duplikat sebelum menjalankannya.
   - Jalankan `database_age_rating_update.sql` untuk database lama agar rating konten dinormalisasi menjadi 13+ atau 18+ dan nilai default rating menjadi 13+.
   - Jalankan `database_kids_content_update.sql` pada database lama agar tabel `contents` memiliki kategori `is_kids` untuk konten Mode Anak.
   - `database_otp_update.sql` ditujukan untuk skema lama `apk_streaming`, bukan database `streamflix` saat ini.
4. **Konfigurasi lokal**: XAMPP lokal dapat memakai nilai default development. Untuk SMTP, atur `STREAMFLIX_GMAIL_ADDRESS`, `STREAMFLIX_GMAIL_APP_PASSWORD`, `STREAMFLIX_SMTP_HOST`, dan `STREAMFLIX_SMTP_PORT`.
5. **Konfigurasi production**: Atur environment variables pada konfigurasi server (jangan commit nilai rahasia):
   - `APP_ENV=production`
   - `TEMPFLIX_DB_HOST`, `TEMPFLIX_DB_NAME`, `TEMPFLIX_DB_USER`, `TEMPFLIX_DB_PASSWORD` (akun DB khusus dengan hak minimum)
   - `TEMPFLIX_SECURE_COOKIES=true` dan `TEMPFLIX_RATE_LIMIT_KEY` (nilai acak rahasia yang stabil)
   - `TEMPFLIX_MAX_VIDEO_UPLOAD_BYTES` sesuai batas PHP/server dan kapasitas storage
   - `MIDTRANS_SERVER_KEY`, `MIDTRANS_CLIENT_KEY`, `MIDTRANS_SIGNATURE_SECRET_KEY`, dan `MIDTRANS_IS_PRODUCTION=false` untuk pengujian sandbox. Server Key, Client Key, dan Signature Secret Key adalah kredensial berbeda; ganti semuanya ke key production dan set `MIDTRANS_IS_PRODUCTION=true` setelah akun Midtrans production aktif.
   - Untuk email reset password, atur `STREAMFLIX_GMAIL_ADDRESS` dan `STREAMFLIX_GMAIL_APP_PASSWORD`. `STREAMFLIX_SMTP_HOST` (default `smtp.gmail.com`) dan `STREAMFLIX_SMTP_PORT` (default `587`) bersifat opsional. Gunakan Google App Password, bukan sandi akun Gmail.
   - Atur URL notifikasi Midtrans menjadi `https://<domain>/midtrans-notification.php`. Aplikasi hanya mengaktifkan membership setelah status diverifikasi server melalui Midtrans.
   - Pembayaran dinonaktifkan bila key belum tersedia. Pastikan domain sudah HTTPS sebelum mengaktifkan checkout production.
   - Paksa HTTP dialihkan ke HTTPS melalui pengaturan hosting. Aplikasi harus menerima environment variables melalui PHP/Apache/PHP-FPM; file `.env` tidak dibaca otomatis oleh aplikasi.
   - Sebelum migrasi data lama, tinjau dan bersihkan akun, data pribadi, serta transaksi development berstatus `paid`; jangan anggap catatan pembayaran lama sebagai bukti transaksi provider.
   - Atur PHP/server dengan `display_errors=Off`, `log_errors=On`, dan batas `upload_max_filesize`/`post_max_size` yang sesuai. Jangan mempercayai IP dari header proxy kecuali proxy tersebut dikonfigurasi sebagai trusted proxy.
6. **Akun admin**: Daftarkan akun melalui halaman register, lalu ubah rolenya menjadi `admin` melalui akses database yang hanya dimiliki operator. Dump database tidak menyediakan akun admin bawaan.
7. **Akses aplikasi**: Kunjungi root domain; `index.php` mengarahkan pengguna yang belum login ke halaman masuk dan pengguna yang sudah login ke area sesuai status akunnya.

## Catatan deploy
- Apache harus mengizinkan `.htaccess`; aturan proyek menonaktifkan directory listing, memblokir file konfigurasi/helper, folder internal, dump SQL, serta akses langsung ke `Videos/`. Untuk Nginx, buat aturan ekuivalen pada konfigurasi virtual host.
- TEMPFLIX memakai Midtrans Snap API, bukan fitur Payment Links. Halaman Payment Links yang kosong tidak menghalangi integrasi. Untuk setiap environment, konfigurasi Server Key (Snap Checkout Write dan Core API Read), Client Key, serta Signature Secret Key yang terpisah untuk memverifikasi notifikasi. Mulai dengan key sandbox dan `MIDTRANS_IS_PRODUCTION=false`; gunakan key production dan `true` hanya setelah HTTPS, URL notifikasi, serta pengujian siap. Jangan bagikan atau simpan key di source code, arsip publik, atau percakapan.
- Untuk cPanel, upload isi proyek terbaru ke document root domain (folder yang berisi `index.php`), import `TEMPFLIX.sql`, aktifkan sertifikat HTTPS, dan pastikan `assets/avatars/` serta `Videos/` dapat ditulis oleh PHP tanpa memberi izin `777`. Jangan upload arsip proyek lama yang berisi data development.
- Jika cPanel tidak menyediakan environment variables, salin [`docs/cpanel-private-config.example.php`](./docs/cpanel-private-config.example.php) ke direktori home akun di luar document root (bukan `public_html`), isi kredensial langsung di salinan privat, dan atur izin file serendah mungkin (misalnya `600`). File tersebut mengisi nilai yang dibaca aplikasi melalui `putenv()`. Di MultiPHP INI Editor, atur `auto_prepend_file` ke path absolut salinan privat, misalnya `auto_prepend_file = "/home/akun/tempflix-private.php"`. Jangan letakkan file rahasia di webroot, jangan masukkan rahasia ke `.htaccess`, dan jangan unggah salinan privat ke repositori. Jika `auto_prepend_file` tidak diizinkan, minta penyedia hosting mengatur environment variables untuk PHP-FPM.
- Video lokal diputar melalui `stream.php`, yang memeriksa login, membership, dan rating usia serta mendukung HTTP Range. URL video eksternal tidak diterima untuk konten karena dapat melewati kontrol akses.
- File video harus dimasukkan ke server secara terpisah. Untuk trafik besar, gunakan object storage/CDN dengan URL bertanda tangan agar streaming tidak memakai worker PHP untuk seluruh transfer.
- File `Videos/` dan database lama tidak otomatis dipindahkan/dibersihkan saat deploy; migrasikan path ke format `Videos/nama-file.mp4` dan tinjau data lama terlebih dahulu. Bersihkan tabel `login_attempts` berkala dengan menghapus catatan berumur lebih dari satu hari.
- Periksa lisensi media, backup database dan video, batas upload PHP, serta log/monitoring sebelum membuka layanan ke publik.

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