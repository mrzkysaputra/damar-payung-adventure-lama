# Damar Payung Adventure

Aplikasi web berbasis Laravel untuk Damar Payung Adventure.

## Anggota dan CRUD

| Anggota | CRUD |
|---|---|
| Aaspina | (isi CRUD milikmu) |
| Aghar | (isi CRUD miliknya) |
| Gaudensius | (isi CRUD miliknya) |

## Kebutuhan

- PHP 8.4 atau lebih baru
- Composer
- MySQL

## Cara Setup

1. Clone repo dan masuk ke foldernya.
2. Install dependency:
   ```bash
   composer install
   ```
3. Salin file env, lalu generate key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   (Di Windows PowerShell: `copy .env.example .env`)
4. Buat dua database di MySQL:
   - `damar_payung` (untuk aplikasi)
   - `damar_payung_test` (untuk testing)
5. Jalankan migrasi dan seeder:
   ```bash
   php artisan migrate --seed
   ```
6. Jalankan aplikasi:
   ```bash
   php artisan serve
   ```

## Alur Git

1. Ambil update terbaru: `git switch develop && git pull origin develop`
2. Buat branch baru dari `develop`: `git switch -c feature/nama-fitur`
3. Kerjakan, lalu commit dengan pesan yang jelas (`feat:`, `fix:`, `chore:`, `docs:`)
4. Push: `git push -u origin feature/nama-fitur`
5. Buka Pull Request ke `develop`, minta review, lalu merge dengan "Create a merge commit"