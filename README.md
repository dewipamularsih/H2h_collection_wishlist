H2H Tracker

Aplikasi web untuk mengelola dan memantau koleksi album serta wishlist H2H. Aplikasi ini dikembangkan menggunakan Laravel dan MySQL dengan antarmuka yang sederhana dan mudah digunakan.

Preview Aplikasi
![image alt]()

Tools:
1.PHP
2.Laravel
3.MySQL
4.HTML & CSS
5.JavaScript

Instalasi dan Menjalankan Aplikasi

1. Clone Repository

git clone https://github.com/dewipamularsih/H2h_collection_wishlist.git

Masuk ke folder proyek:

cd H2h_collection_wishlist

2. Instalasi Dependency

composer install

3. Konfigurasi Environment

Salin file .env.example menjadi .env jika file .env belum tersedia.

copy .env.example .env

Buat application key:

php artisan key:generate

4. Konfigurasi Database

Pastikan MySQL sudah berjalan melalui XAMPP atau Laragon.

Buat database kosong dengan nama:

CREATE DATABASE h2h_tracker;

Database juga dapat dibuat melalui phpMyAdmin.

Sesuaikan konfigurasi database pada file .env:

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=h2h_tracker
DB_USERNAME=root
DB_PASSWORD=

Sesuaikan DB_USERNAME dan DB_PASSWORD dengan konfigurasi MySQL di komputer masing-masing.

5. Migrasi dan Seeder

Jalankan perintah berikut untuk membuat tabel sekaligus memasukkan data awal:

php artisan migrate --seed

6. Jalankan Aplikasi

php artisan serve

Buka aplikasi melalui browser:

http://127.0.0.1:8000

Catatan

Pastikan PHP, Composer, dan MySQL sudah terinstal.

Pastikan ekstensi PHP yang dibutuhkan Laravel telah diaktifkan.

Jalankan MySQL sebelum menjalankan migrasi database.

File .env tidak disertakan dalam repository. Konfigurasikan berdasarkan .env.example.

Developer

Dewi Pamularsih

GitHub: @dewipamularsih
