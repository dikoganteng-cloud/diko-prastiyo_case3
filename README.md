# PasarKita

Aplikasi inventaris toko sederhana untuk tugas Case 3, dibangun dengan Laravel, Livewire 4, Tailwind CSS, dan Flux UI.

## Fitur

- Daftar akun, login, dan logout manual menggunakan Livewire, `Hash::make()`, dan `Auth::attempt()`.
- Dashboard inventaris dengan pencarian langsung, filter kategori, dan ringkasan stok.
- CRUD produk dengan soft delete, tempat sampah, restore, dan hapus permanen.
- Lima contoh produk dari `ProductSeeder`.
- Cache untuk daftar produk dan statistik, dengan invalidasi saat data berubah.
- UI responsif, notifikasi Alpine.js, dan menu Info Sistem.

## Menjalankan aplikasi

Pastikan PHP, Composer, dan Node.js tersedia. Salin `.env.example` menjadi `.env`, lalu jalankan:

```sh
composer install
npm install
php artisan key:generate
php artisan migrate --seed
npm run build
php artisan serve
```

Buka `http://localhost:8000`, lalu buat akun melalui halaman **Daftar**. Database bawaan di `.env.example` menggunakan SQLite.

## Pengembangan dan pengujian

Jalankan Vite dengan `npm run dev` selama pengembangan, atau `npm run build` sebelum membuka aplikasi melalui HTTPS/Dev Tunnel. Layout memakai `@vite` dan manifest hasil build agar stylesheet dimuat dari origin aplikasi, bukan dari URL HTTP localhost.

Jalankan pengujian dengan:

```sh
php artisan test
```
