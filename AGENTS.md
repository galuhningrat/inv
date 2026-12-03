# Aturan Kerja Codex - Proyek SINADAS (RBAC)

## Batasan Keamanan & Lingkungan
- DILARANG membaca, menampilkan isi, atau mengubah file .env.
- DILARANG menghubungkan aplikasi atau menjalankan migrasi destruktif (migrate:fresh, db:wipe) ke host database remote (202.10.41.76).
- Gunakan konfigurasi testing (sinadas_testing lokal di 127.0.0.1) untuk seluruh pengujian otomatis.

## Standar Implementasi RBAC
- Setiap pembatasan hak akses wajib terpusat pada Laravel Policy, Gate, atau Middleware (hindari pengecekan role manual yang tersebar di Blade/Controller).
- Wajib menyertakan Feature Test untuk setiap perubahan otorisasi: skenario akses sah, penolakan akses lintas unit/divisi, dan penolakan role tidak berwenang.
- Wajib menjalankan php artisan test setiap selesai mengubah kode untuk memastikan tidak ada regresi.
