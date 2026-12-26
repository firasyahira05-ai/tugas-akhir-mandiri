# Dapur Ibu Rumah Tangga

Web ini dibuat dengan *Laravel* dan database *MySQL*. Pengguna bisa mencari resep berdasarkan bahan yang ada di kulkas.

## Fitur Utama
- Login dan logout
- Cari resep berdasarkan bahan
- Filter kategori makanan dan minuman
- Lihat, tambah, edit, dan hapus resep
- Unggah foto resep

## Cara Menjalankan
Siapkan PHP, Composer, dan MySQL (XAMPP).

1. composer install
2. copy .env.example .env
3. php artisan key:generate
4. Buat database isi_kulkas, lalu atur koneksi MySQL di .env
5. php artisan migrate --seed
6. php -S 127.0.0.1:8000 -t public

## Akun Demo
- Username: admin
- Password: admin123
