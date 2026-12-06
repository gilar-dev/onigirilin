# Onigirilin

Katalog onigiri untuk usaha rumahan di Yogyakarta. Pelanggan dapat melihat isi dan harga paket, memilih varian, lalu membuka WhatsApp dengan pesan yang sudah terisi. Pemilik toko mengonfirmasi pesanan dan pembayaran secara manual.

![Onigiri Onigirilin dalam kemasan](public/images/onigiri-packaging.jpg)

## Fitur

- **Katalog** menampilkan varian yang aktif dan tersedia, lengkap dengan foto, deskripsi, dan harga satuan.
- **Paket bundle** menggabungkan minimal dua varian berbeda. Admin menentukan harga paket secara mandiri. Jika salah satu varian habis, paket ikut disembunyikan.
- **Ulasan** menggunakan tautan sekali pakai. Pelanggan mengisi nama tampilan, nilai 1–5, dan komentar tanpa membuat akun. Admin dapat menyetujui, menolak, menandai unggulan, atau menghapus ulasan.
- **Beranda** menampilkan hingga enam ulasan yang disetujui. Tautan ke direktori muncul saat ada lebih banyak ulasan.
- **Notifikasi** mengirim ringkasan ulasan baru dan tautan moderasi melalui Laravel Mail. Pengiriman dapat memakai Resend.
- **Panel admin** menyediakan ringkasan toko, pengelolaan menu dan foto, paket, serta moderasi ulasan.

Halaman Promo masih dalam pengembangan. Pemrosesan pesanan dan pembayaran berlangsung di luar aplikasi.

## Menjalankan proyek secara lokal

Gunakan PHP 8.5 dengan PDO SQLite, Composer 2, Node.js 22.12 atau lebih baru dalam seri 22, dan npm. Proyek menggunakan Laravel 13, Blade, Tailwind CSS 4, serta Vite 8.

Dari direktori hasil kloning, jalankan perintah berikut untuk instalasi baru.

```sh
composer setup
php artisan storage:link
php artisan app:create-admin-user
```

`composer setup` memasang dependensi dari lockfile, menyiapkan `.env`, membuat database SQLite di `database/database.sqlite`, menjalankan migrasi, dan membangun aset. Perintah pembuatan admin meminta nama, email unik, serta kata sandi minimal 12 karakter beserta konfirmasinya. Kata sandi disimpan dalam bentuk hash.

Untuk pengembangan, jalankan setiap perintah berikut di terminal terpisah.

| Perintah | Fungsi |
| --- | --- |
| `php artisan serve` | Menjalankan aplikasi Laravel |
| `npm run dev` | Menjalankan Vite dan memuat ulang halaman saat Blade berubah |
| `php artisan queue:work` | Memproses email jika `QUEUE_CONNECTION=database` |

Buka alamat yang ditampilkan `artisan serve`. Gunakan host dan port yang sama pada `APP_URL` agar tautan dalam email dan foto lokal dapat diakses. Masuk lewat `/admin/login`, lalu tambahkan dua varian aktif melalui **Menu** sebelum membuat paket.

### Menggunakan database yang sudah ada

Periksa `DB_CONNECTION` dan `DB_DATABASE` sebelum menjalankan `php artisan migrate`. Instalasi lama dapat menggunakan berkas SQLite bernama `users` di root. Simpan cadangan di luar repository sebelum memperbarui atau mengganti checkout. Gunakan jalur absolut ke berkas tersebut jika ingin tetap memakai data lama.

Migrasi tambahan membuat tabel sesi, cache, dan antrean yang belum tersedia. Akun baru mendapat role `customer` secara default. Nilai lama `costumer` dinormalisasi menjadi `customer`. Role admin yang sudah tersimpan tetap berlaku. Rollback kedua migrasi ini mempertahankan tabel operasional dan default role yang aman.

## Alur penggunaan

| Rute | Kegunaan |
| --- | --- |
| `/` | Katalog, paket, ulasan, dan tautan pemesanan |
| `/reviews` | Direktori ulasan yang telah disetujui |
| `/review/{token}` | Formulir pelanggan dari tautan undangan |
| `/admin` | Dashboard dengan akses khusus admin |
| `/admin/products` | Kelola varian, harga, ketersediaan, dan foto |
| `/admin/bundles` | Susun, ubah, atau nonaktifkan paket |
| `/admin/reviews` | Buat tautan dan moderasi ulasan |

**Paket pertama.** Saat tabel `bundles` kosong, beranda memakai tiga penawaran bawaan. Setelah paket pertama disimpan, seluruh penawaran di beranda berasal dari database. Nonaktifkan semua paket untuk menyembunyikan bagian ini.

**Undangan ulasan.** Pilih **Buat tautan ulasan**, salin tautannya, lalu berikan kepada satu pelanggan. Database menyimpan hash token. Undangan mandiri tetap berlaku sampai ulasan valid tersimpan. Pembaruan `used_at` dan penyimpanan ulasan berlangsung dalam satu transaksi. Penggunaan ulang menghasilkan HTTP 410.

## Konfigurasi layanan

Salin pengaturan dari [contoh lingkungan](.env.example). Simpan kredensial di lingkungan aplikasi atau pengelola rahasia penyedia hosting.

| Pengaturan | Kegunaan |
| --- | --- |
| `APP_URL` | URL publik untuk tautan moderasi dan aset yang dibuat worker |
| `MAIL_MAILER=log` | Meninjau isi email lokal di log aplikasi |
| `MAIL_MAILER=resend`, `RESEND_API_KEY` | Mengirim email melalui Resend |
| `MAIL_FROM_ADDRESS`, `MAIL_FROM_NAME` | Identitas pengirim dengan domain yang sudah diverifikasi |
| `REVIEW_NOTIFICATION_EMAIL` | Alamat penerima notifikasi toko |
| `QUEUE_CONNECTION=database` | Menyimpan pekerjaan di tabel `jobs` untuk diproses worker |

Foto produk memakai disk `public`. Lokal menggunakan `storage/app/public` melalui tautan `public/storage`. Pada hosting dengan filesystem sementara, hubungkan disk `public` ke penyimpanan objek persisten dengan URL publik. Formulir menerima JPEG, PNG, dan WebP hingga 2 MB.

## Struktur kode

| Lokasi | Tanggung jawab |
| --- | --- |
| [routes/web.php](routes/web.php) | Rute pengunjung, sesi login, serta grup middleware admin |
| [Controllers/Storefront](app/Http/Controllers/Storefront) | Beranda, direktori ulasan, dan pengiriman ulasan pelanggan |
| [Controllers/Admin](app/Http/Controllers/Admin) | Login, dashboard, dan tindakan pengelola toko |
| [app/Http/Requests](app/Http/Requests) | Otorisasi dan validasi formulir produk dan paket |
| [app/Models](app/Models) | Relasi Eloquent serta aturan publikasi produk, paket, dan ulasan |
| [app/Mail](app/Mail) | Notifikasi, pengulangan pengiriman, dan pencatatan kegagalan |
| [views/storefront](resources/views/storefront) | Halaman beranda dan ulasan pelanggan |
| [views/admin](resources/views/admin) | Login, dashboard, daftar, dan formulir admin |
| [views/components](resources/views/components) | Bagian beranda di `home` dan kartu ulasan bersama di `reviews` |
| [views/layouts](resources/views/layouts) dan [views/mail](resources/views/mail) | Tata letak halaman dan template email |
| [database/migrations](database/migrations) | Perubahan skema untuk instalasi baru dan lama |
| [tests](tests) | Pengujian unit dan fitur |

## Pemeliharaan

Jalankan `composer check` sebelum membuka pull request. [GitHub Actions](.github/workflows/checks.yml) menjalankan pemeriksaan yang sama pada push dan pull request dengan SQLite sementara.

```sh
php vendor/bin/pint app bootstrap config database routes tests
php artisan test --filter=AdminBundleTest
composer check
```

Perintah pertama memperbaiki format PHP. Perintah kedua menjalankan satu kelompok tes. Perintah terakhir memeriksa gaya kode, menjalankan PHPUnit dengan SQLite di memori, lalu membangun aset produksi.

- **Perubahan skema** — buat migrasi baru dan uji dengan database kosong serta salinan data lama. Periksa `php artisan migrate:status` sebelum rilis.
- **Perubahan aturan bisnis** — tambahkan tes regresi di `tests/Feature`. Gunakan simulasi email dan storage agar pengujian terisolasi.
- **Rilis** — jalankan `composer install --no-dev --optimize-autoloader`, `npm ci`, dan `npm run build` saat build. Setelah koneksi database tersedia, jalankan `php artisan migrate --force` pada tahap deploy.
- **Operasional** — gunakan `APP_DEBUG=false` di produksi. Pastikan worker memproses antrean yang sesuai. Gunakan `php artisan queue:failed` untuk menelusuri kegagalan dan periksa log berdasarkan `review_id`.
