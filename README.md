# My Daily Journal

Aplikasi web jurnal harian berbasis PHP, MySQL, Bootstrap 5, dan jQuery AJAX (fitur manajemen artikel dengan CRUD serta pencarian *real-time*).

## Fitur Utama
- **Halaman Publik (`index.php`)**: Menampilkan 4 artikel game secara dinamis dari database (Dark Souls, CS2, Elden Ring, DayZ), galeri carousel 4 slide, jadwal kuliah, profil, jam/tanggal *real-time*, tombol *scroll to top*, serta *theme switcher* (Light/Dark Mode).
- **Autentikasi Admin (`login.php` & `logout.php`)**: Login berbasis *session* dan *prepared statement*.
- **Dashboard Admin (`admin.php` & `dashboard.php`)**: Ringkasan jumlah artikel yang tersimpan.
- **CRUD Artikel (`article.php` & `upload_foto.php`)**: Tambah, edit, dan hapus artikel beserta unggah/validasi gambar (JPG, JPEG, PNG, GIF; maks. 500 KB).
- **Pencarian Real-Time (`article_search.php`)**: Pencarian artikel dengan jQuery AJAX (minimal 3 karakter atau kosong) pada kolom judul, isi, tanggal, dan username dilengkapi *highlight* kata kunci.

## Struktur File
- `index.php` — Halaman utama publik
- `koneksi.php` — Konfigurasi koneksi database MySQL (`webdailyjournal`)
- `login.php` / `logout.php` — Login dan logout admin
- `admin.php` — Layout utama panel admin (memuat CDN jQuery 3.7.1)
- `dashboard.php` — Ringkasan data artikel
- `article.php` — Halaman manajemen artikel, form modal tambah, skrip AJAX, serta proses simpan/edit/hapus
- `article_search.php` — Endpoint AJAX pencarian artikel dan modal edit/hapus per baris
- `upload_foto.php` — Fungsi validasi dan unggah gambar
- `webdailyjournal.sql` — Skema database dan data awal (Dark Souls, CS2, Elden Ring, DayZ)
- `img/` — Seluruh aset gambar web (`logo.png`, `banner.jpg`, `profile.png`, `dark_souls.jpg`, `cs2.jpg`, `elden_ring.jpg`, `dayz.jpg`, `galeri1.jpg`–`galeri4.jpg`)

## Cara Menjalankan Secara Lokal (XAMPP)
1. Salin seluruh file beserta folder `img/` ke `xampp/htdocs/[nama_folder]`.
2. Jalankan **Apache** dan **MySQL** di XAMPP Control Panel.
3. Buka `http://localhost/phpmyadmin/`, lalu impor file `webdailyjournal.sql` (jika database `webdailyjournal` sudah ada sebelumnya, hapus dulu tabel `article` atau *drop* database lama agar 4 data baru masuk dengan bersih).
4. Akses web melalui `http://localhost/[nama_folder]/` dan login admin di `http://localhost/[nama_folder]/login.php`.

### Konfigurasi database

Secara default, aplikasi menggunakan database lokal `webdailyjournal` dengan pengguna MySQL `root` tanpa password. Untuk hosting atau konfigurasi lokal lain, salin `config.local.php.example` menjadi `config.local.php`, lalu isi hostname, username, password, dan nama database. File `config.local.php` dikecualikan dari Git agar kredensial tidak ikut dipublikasikan.

Pada InfinityFree, gunakan detail koneksi MySQL yang tercantum di panel hosting; nama database biasanya memiliki prefiks akun.

> **Akun demo lokal:** username `admin`, password `123` (disimpan dengan MD5 pada versi latihan ini — ganti kredensial dan gunakan `password_hash()` sebelum dipublikasikan ke server publik).

## Catatan
Repository ini menggunakan PHP dan MySQL sehingga **tidak dapat dijalankan melalui GitHub Pages** (yang hanya mendukung file statis HTML/CSS/JS). Untuk *hosting* online, gunakan layanan yang mendukung PHP & MySQL (misalnya InfinityFree).
