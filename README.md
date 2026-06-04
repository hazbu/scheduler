# Sistem Manajemen Penjadwalan Kegiatan (Scheduler)
**Uji Kompetensi BNSP - Junior Web Developer**

Aplikasi berbasis web untuk mengelola dan memantau agenda kegiatan organisasi. Sistem ini dirancang untuk memfasilitasi Staff dalam mengajukan agenda dan Kepala untuk mengonfirmasi kehadiran.

---

## 🚀 Fitur Utama

1.  **Sistem Autentikasi**:
    *   Registrasi User (Staff & Kepala).
    *   Login Manual & Keamanan Password (Bcrypt).
    *   Integrasi **JWT (JSON Web Token)** untuk kesiapan integrasi API.
2.  **Manajemen Role (RBAC)**:
    *   **Staff**: Membuat, melihat, mengedit, dan menghapus (CRUD) agenda kegiatan miliknya.
    *   **Kepala**: Melihat seluruh daftar agenda dan melakukan konfirmasi kehadiran (Terima/Tolak).
3.  **Manajemen Kegiatan (CRUD)**:
    *   Input Nama Kegiatan, Deskripsi, Tanggal, Jam Mulai, dan Jam Selesai.
    *   Tracking status progres kegiatan (Pending, Ongoing, Completed, Canceled).
4.  **UI Modern**:
    *   Menggunakan **Tailwind CSS v4** untuk tampilan responsif dan profesional.
    *   Komponen kartu (cards) dan tabel modern.

## 🛠️ Teknologi yang Digunakan

-   **Framework**: Laravel 11+
-   **Database**: SQLite (Default) / MySQL
-   **Styling**: Tailwind CSS
-   **Auth**: Laravel Native Auth + JWT (php-open-source-saver/jwt-auth)
-   **Icons**: Heroicons (SVG)

## 📋 Persyaratan Sistem

-   PHP >= 8.3
-   Composer
-   Node.js & NPM

## ⚙️ Instalasi

1.  **Clone repositori atau extract file project.**
2.  **Install dependensi PHP**:
    ```bash
    composer install
    ```
3.  **Install dependensi Frontend**:
    ```bash
    npm install && npm run build
    ```
4.  **Salin file environment**:
    ```bash
    cp .env.example .env
    ```
5.  **Generate app key & JWT secret**:
    ```bash
    php artisan key:generate
    php artisan jwt:secret
    ```
6.  **Setup Database & Seed**:
    ```bash
    php artisan migrate:fresh --seed
    ```
7.  **Jalankan Server**:
    ```bash
    php artisan serve
    ```

## 🔐 Akun Uji Coba

Gunakan akun berikut untuk masuk ke sistem setelah menjalankan perintah `seed`:

| Role | Email | Password | Hak Akses |
| :--- | :--- | :--- | :--- |
| **Staff** | `staff@example.com` | `password` | CRUD Agenda |
| **Kepala** | `kepala@example.com` | `password` | Konfirmasi Agenda |

---
*Dibuat untuk keperluan sertifikasi kompetensi Junior Web Developer.*
