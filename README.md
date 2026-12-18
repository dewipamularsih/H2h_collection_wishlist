Ekstrak zip, lalu buka terminal di folder h2h-tracker-app.
Nyalakan MySQL (Start di XAMPP atau Laragon).
Buat database kosong bernama h2h_tracker. Bisa lewat phpMyAdmin, atau:
mysql -u root -e "CREATE DATABASE h2h_tracker"

File .env sudah diatur untuk root tanpa password di 127.0.0.1:3306. Kalau MySQL kamu pakai password, ubah DB_PASSWORD di .env.

Buat tabel dan isi data awal (member dan album):
php artisan migrate --seed
Jalankan server:
php artisan serve
Buka http://127.0.0.1:8000 di browser.