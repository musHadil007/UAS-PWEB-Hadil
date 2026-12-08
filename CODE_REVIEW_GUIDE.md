# Panduan Code Review — LaravelBlog (UAS Praktikum PWEB)

Dokumen ini digunakan sebagai panduan untuk melakukan *code review* dan demonstrasi proyek **LaravelBlog** sesuai ketentuan UAS Praktikum Pemrograman Berbasis Website (PWEB).

---

## 1. Checklist Ketentuan Teknis (Wajib)

### A. CRUD Menggunakan Database (Minimal 2 Entitas Berelasi)
- **Entitas & Tabel**:
  - `users` (ditambah kolom `role` melalui migrasi `2026_12_08_000001_add_role_to_users_table.php`)
  - `categories` (`id`, `name`, `slug`, `timestamps`)
  - `posts` (`id`, `user_id` FK -> `users.id`, `category_id` FK -> `categories.id`, `title`, `slug`, `body`, `timestamps`)
- **Relasi Eloquent**:
  - `Category::posts()` -> `hasMany(Post::class)`
  - `Post::user()` -> `belongsTo(User::class)`
  - `Post::category()` -> `belongsTo(Category::class)`
- **Operasi CRUD**:
  - **Posts** (`app/Http/Controllers/PostController.php`):
    - Create: `create()`, `store()`
    - Read: `index()`, `HomeController@index`, `HomeController@show`
    - Update: `edit()`, `update()`
    - Delete: `destroy()`
  - **Categories** (`app/Http/Controllers/CategoryController.php`):
    - Create: `create()`, `store()`
    - Read: `index()`
    - Update: `edit()`, `update()`
    - Delete: `destroy()`
- **Verifikasi**: Semua data berasal dari database (bukan array statis), dan telah di-seed melalui `database/seeders/DatabaseSeeder.php`.

### B. Blade Template Layouting
- **Layout Utama**:
  - `resources/views/layouts/app.blade.php` (layout publik & user)
  - `resources/views/layouts/admin.blade.php` (layout admin dengan sidebar)
- **Direktif Blade**:
  - `@yield('title')` dan `@yield('content')` pada layout.
  - `@extends('layouts.app')` / `@extends('layouts.admin')` dan `@section(...)` pada seluruh view (`home/`, `auth/`, `user/`, `admin/`).

### C. Middleware
- **Custom Middleware**: `app/Http/Middleware/RoleMiddleware.php`
  - Mengecek `auth()->check()` (redirect ke `/login` jika belum login).
  - Mengecek `auth()->user()->role !== $role` (mengembalikan `abort(403, 'Akses ditolak.')` jika role tidak sesuai).
- **Registrasi Alias**: Didaftarkan sebagai `'role'` di `bootstrap/app.php`.
- **Penerapan pada Route (`routes/web.php`)**:
  - Grup `/admin/*` menggunakan `middleware(['auth', 'role:admin'])`.
  - Grup `/user/*` menggunakan `middleware('auth')`.

### D. Role & Hak Akses (Minimal 2 Role)
- **Role `admin`**:
  - Login diarahkan ke `/admin/dashboard`.
  - Dapat mengakses `/admin/dashboard`, CRUD `/admin/posts`, dan CRUD `/admin/categories`.
- **Role `user`**:
  - Login/register diarahkan ke `/user/dashboard`.
  - Dapat membaca artikel di halaman publik (`/` dan `/post/{slug}`).
  - Jika mencoba mengakses `/admin/*`, ditolak dengan HTTP **403 Forbidden**.

---

## 2. Alur Pengujian & Demo Video

1. **Halaman Publik (`/`)**:
   - Pastikan daftar artikel tampil beserta kategori, ringkasan, penulis, dan sidebar jumlah artikel per kategori.
   - Klik salah satu judul artikel untuk membuka halaman detail (`/post/{slug}`).
2. **Uji Middleware (Belum Login)**:
   - Akses `/admin/dashboard` atau `/user/dashboard` tanpa login -> harus diarahkan ke `/login`.
3. **Uji Role `user`**:
   - Login dengan `user@blog.com` / `password` -> masuk ke `/user/dashboard`.
   - Coba akses `/admin/dashboard` -> harus muncul `403 Akses ditolak.`.
4. **Uji Role `admin` & CRUD**:
   - Logout, lalu login dengan `admin@blog.com` / `password` -> masuk ke `/admin/dashboard`.
   - Buka menu **Kategori**: tambah, edit, dan hapus kategori.
   - Buka menu **Posts**: tambah, edit, dan hapus artikel, lalu cek hasilnya di halaman publik (`/`).

---

## 3. Ketentuan Pengumpulan
- Pastikan proyek sudah di-push ke **GitHub repository (Public)**.
- Pastikan video demo sudah di-upload ke **YouTube (Public / Unlisted)** dengan menampilkan fitur utama, CRUD, middleware, dan perbedaan hak akses role.
