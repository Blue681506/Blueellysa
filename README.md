# 🏨 Bluellysia Luxury Hotel - Management System

Bluellysia Luxury Hotel Management System adalah aplikasi berbasis web yang dirancang khusus untuk mempermudah pengelolaan operasional hotel. Dibangun menggunakan framework **Laravel**, styling modern dengan **TailwindCSS**, dan database **SQLite**, sistem ini menyediakan solusi lengkap dari landing page premium hingga pengelolaan kamar, data tamu, reservasi, dan pembayaran secara terintegrasi.

---

## ✨ Fitur Utama

Sistem ini memiliki modul-modul utama sebagai berikut:

### 1. 🌐 Elegant Landing Page
*   Tampilan depan hotel yang premium dan responsif dengan nuansa warna emas (*gold*) dan gelap (*dark mode*) yang mewah.
*   Tombol navigasi langsung ke halaman Dashboard dan Daftar Kamar.

### 2. 🔑 Autentikasi Pengguna & Profil (Laravel Breeze)
*   Sistem registrasi, login, dan logout yang aman untuk Admin/Staff hotel.
*   Halaman manajemen profil untuk memperbarui data diri staff dan mengubah kata sandi.

### 3. 📊 Dashboard Utama
*   Halaman ringkasan statistik operasional hotel (jumlah kamar, tamu aktif, reservasi, pembayaran, dll.).
*   Visualisasi yang memudahkan staff memantau status operasional secara *real-time*.

### 4. 🛏️ Manajemen Kamar (Rooms Management)
*   Menambahkan, mengedit, melihat detail, dan menghapus data kamar (CRUD).
*   Menyimpan data **Nomor Kamar**, **Tipe Kamar**, **Harga per Malam**, **Status Kamar** (*Available*, *Booked*, *Maintenance*).
*   Fitur unggah/upload foto kamar untuk mempermudah visualisasi.

### 5. 👥 Manajemen Tamu (Guests Management)
*   Pengelolaan data pelanggan/tamu yang menginap (CRUD).
*   Menyimpan data **Nama Lengkap**, **Nomor Telepon**, **Email**, **Alamat**, dan **Nomor Identitas (KTP/Passport)**.

### 6. 📅 Manajemen Reservasi (Reservations Management)
*   Pencatatan booking kamar oleh tamu (CRUD).
*   Menghubungkan data **Staff (User)**, **Kamar (Room)**, dan **Tamu (Guest)**.
*   Menyimpan **Tanggal Check-in**, **Tanggal Check-out**, **Total Harga** (otomatis dihitung berdasarkan lama menginap dan harga kamar), serta **Status Reservasi** (*Pending*, *Confirmed*, *Completed*, *Cancelled*).

### 7. 💳 Manajemen Pembayaran (Payments Management)
*   Pencatatan transaksi pembayaran untuk setiap reservasi (CRUD).
*   Menyimpan data **Jumlah Bayar (Amount)**, **Metode Pembayaran** (*Cash*, *Transfer*, *QRIS*), **Status Pembayaran** (*Paid*, *Unpaid*), dan **Tanggal Pembayaran**.

---

## 🗄️ Struktur Database & Relasi

Aplikasi ini menggunakan 5 tabel utama:

1.  **`users`**: Menyimpan akun administrator/staff hotel untuk mengelola sistem.
2.  **`rooms`**: Menyimpan detail kamar hotel termasuk nomor, tipe, harga per malam, status, dan foto kamar.
3.  **`guests`**: Menyimpan data identitas tamu yang melakukan pemesanan.
4.  **`reservations`**: Menyimpan transaksi pemesanan kamar. Berelasi dengan tabel `users` (sebagai staff pemroses), `rooms` (kamar yang dipesan), dan `guests` (tamu yang memesan).
5.  **`payments`**: Menyimpan detail pembayaran dari reservasi terkait. Berelasi langsung dengan tabel `reservations`.

---

## 🛠️ Teknologi yang Digunakan

*   **Backend Framework:** Laravel 11 (PHP 8.2+)
*   **Frontend Styling:** TailwindCSS & Blade Templating Engine
*   **Database:** SQLite (Bisa dikonfigurasi ke MySQL/PostgreSQL di `.env`)
*   **Asset Bundler:** Vite
*   **Authentication:** Laravel Breeze

---

## 📋 Prasyarat (Prerequisites)

Pastikan perangkat Anda telah terinstall perangkat lunak berikut:
*   [PHP >= 8.2](https://www.php.net/) (Pastikan ekstensi pdo_sqlite aktif)
*   [Composer](https://getcomposer.org/)
*   [Node.js & NPM](https://nodejs.org/)
*   [Git](https://git-scm.com/)

---

## 🚀 Panduan Instalasi Lokal

Ikuti langkah-langkah di bawah ini untuk menjalankan project di komputer lokal Anda:

### 1. Clone Repositori
```bash
git clone https://github.com/Blue681506/Blueellysa.git
cd bluellysia-hotel
```

### 2. Install Dependensi PHP & Javascript
```bash
# Install PHP packages
composer install

# Install Javascript packages
npm install
```

### 3. Konfigurasi Environment File
Salin file `.env.example` menjadi `.env`:
*   Di **Windows (CMD/PowerShell)**:
    ```powershell
    copy .env.example .env
    ```
*   Di **Linux/macOS**:
    ```bash
    cp .env.example .env
    ```

### 4. Setup Database SQLite
1.  Buat file database kosong bernama `bluellysia_hotel.sqlite` di dalam folder `database/`:
    *   Di **Windows (PowerShell)**:
        ```powershell
        New-Item -Path .\database\bluellysia_hotel.sqlite -ItemType File
        ```
    *   Di **Linux/macOS**:
        ```bash
        touch database/bluellysia_hotel.sqlite
        ```
2.  Buka file `.env` baru Anda, dan pastikan konfigurasi databasenya mengarah ke file SQLite tersebut:
    ```env
    DB_CONNECTION=sqlite
    DB_DATABASE=C:\Users\royyan\bluellysia-hotel\database\bluellysia_hotel.sqlite
    ```
    *(Sesuaikan path database dengan lokasi folder di komputer Anda).*

### 5. Generate Application Key
```bash
php artisan key:generate
```

### 6. Jalankan Migrasi dan Seeder Database
Jalankan perintah ini untuk membuat tabel-tabel di database beserta data uji bawaan (User default):
```bash
php artisan migrate --seed
```
*   **Default Login Staff/Admin:**
    *   **Email:** `test@example.com`
    *   **Password:** `password`

### 7. Compile Assets (Frontend)
Jalankan Vite dev server untuk mengcompile TailwindCSS dan JS:
```bash
npm run dev
```

### 8. Jalankan Server Lokal Laravel
Di terminal terpisah, jalankan server PHP Laravel:
```bash
php artisan serve
```

Aplikasi sekarang dapat diakses melalui browser di alamat: **`http://127.0.0.1:8000`**

---

## 📄 Lisensi

Project ini dilisensikan di bawah [MIT license](https://opensource.org/licenses/MIT).
