# Sistem Magang - Panduan Setup

## File yang Sudah Dibuat

### 1. Migrasi Database
- `database/migrations/2024_01_01_000001_create_departments_table.php`
- `database/migrations/2024_01_01_000002_create_lowongans_table.php`
- `database/migrations/2024_01_01_000003_create_pendaftars_table.php`

### 2. Seeder
- `database/seeders/DepartmentSeeder.php`

### 3. Models
- `app/Models/Department.php`
- `app/Models/Lowongan.php`
- `app/Models/Pendaftar.php`

### 4. Controllers
- `app/Http/Controllers/AuthController.php`
- `app/Http/Controllers/DashboardController.php`
- `app/Http/Controllers/LowonganController.php`
- `app/Http/Controllers/PendaftarController.php`

### 5. Views
**Login:**
- `resources/views/login/login.blade.php`

**Dashboard:**
- `resources/views/dashboard/admin.blade.php`
- `resources/views/dashboard/guest.blade.php`

**Admin:**
- `resources/views/lowongan/index.blade.php`
- `resources/views/lowongan/create.blade.php`
- `resources/views/lowongan/edit.blade.php`
- `resources/views/admin/pendaftar.blade.php`
- `resources/views/admin/laporan.blade.php`

**Guest:**
- `resources/views/guest/lowongan.blade.php`
- `resources/views/guest/daftar.blade.php`

### 6. Routes
- `routes/web.php` (sudah diupdate)

## Cara Menjalankan

1. **Jalankan Migrasi:**
   ```bash
   php artisan migrate
   ```

2. **Jalankan Seeder:**
   ```bash
   php artisan db:seed --class=DepartmentSeeder
   ```

3. **Buat User Admin (Opsional):**
   ```bash
   php artisan tinker
   ```
   Lalu jalankan:
   ```php
   \App\Models\User::create([
       'name' => 'Admin',
       'email' => 'admin@test.com',
       'password' => bcrypt('password')
   ]);
   ```

4. **Jalankan Server:**
   ```bash
   php artisan serve
   ```

5. **Akses Aplikasi:**
   - URL: http://localhost:8000
   - Login Admin: admin@test.com / password
   - Atau klik "Masuk Sebagai Guest"

## Fitur

### Guest (Tanpa Login):
- Lihat daftar lowongan magang
- Daftar magang dengan mengisi form
- Upload CV (PDF, max 2MB)

### Admin (Perlu Login):
- Dashboard admin
- CRUD Master Lowongan
- Seleksi Pendaftar (Approve/Reject)
- Laporan lengkap dengan statistik

## Struktur Database

### Tabel Departments
- id
- name
- timestamps

### Tabel Lowongans
- id
- dept_id (FK ke departments)
- posisi
- quota
- deskripsi
- user_create
- user_update
- timestamps

### Tabel Pendaftars
- id
- id_lowongan (FK ke lowongans)
- name
- gender (L/P)
- dob
- address
- no_telp
- university
- major
- ipk
- status (P=Pending, A=Approved, R=Rejected)
- path_cv
- timestamps

## Catatan
- Sistem ini dibuat sangat sederhana untuk keperluan praktikum
- Fokus pada fungsionalitas, bukan tampilan
- Semua styling inline untuk kemudahan
