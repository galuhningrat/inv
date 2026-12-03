# SINADAS — Aturan Kerja Codex (RBAC)

## Batasan Keamanan & Database
- DILARANG membaca, menampilkan isi, atau mengubah file .env.
- DILARANG menghubungkan aplikasi atau menjalankan perintah destruktif (migrate:fresh, db:wipe) ke host database remote (202.10.41.76).
- Gunakan konfigurasi testing lokal (127.0.0.1) di phpunit.xml untuk seluruh pengujian otomatis.

## Standar Implementasi RBAC
- Terapkan otorisasi terpusat menggunakan Laravel Policy, Gate, dan Middleware; jangan hanya menyembunyikan menu di Blade.
- Terapkan query-level data scoping per unit/kepemilikan untuk mencegah IDOR.
- Wajib menyertakan Feature Test (akses sah, penolakan lintas unit, dan penolakan role tidak berwenang) serta menjalankan php artisan test setiap selesai perubahan.
