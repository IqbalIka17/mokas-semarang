# Rencana Pengembangan Aplikasi MOKAS Semarang

Saya telah menganalisis dokumen `summary.md` dan `halaman.md`. Berikut adalah rencana pengembangan aplikasi web MOKAS Semarang menggunakan PHP Native dan Bootstrap 5.

## 1. Struktur Database (MySQL)

Akan dibuat database `mokas_db` dengan tabel-tabel berikut:

*   **`users`**: Menyimpan data pengguna (Pembeli, Penjual, Dealer, Admin, Tim Verifikasi).
    *   Kolom: `id`, `username`, `email`, `password`, `role`, `phone`, `address`, `ktp_number`.
*   **`cars`**: Menyimpan data mobil yang dijual.
    *   Kolom: `id`, `user_id`, `brand`, `model`, `year`, `transmission`, `kilometers`, `fuel`, `price`, `description`, `status` (pending, verified, sold), `created_at`.
*   **`car_images`**: Menyimpan foto-foto mobil (Max 7 per mobil).
    *   Kolom: `id`, `car_id`, `image_path`.
*   **`subscriptions`**: Menyimpan status langganan penjual (Silver, Gold, Platinum).
    *   Kolom: `id`, `user_id`, `package_type`, `start_date`, `end_date`, `status`.
*   **`inspections`**: Menyimpan hasil verifikasi dari tim inspeksi.
    *   Kolom: `id`, `car_id`, `verifier_id`, `physical_check`, `document_check`, `price_check`, `result` (pass/fail).
*   **`transactions`**: Mencatat riwayat booking/transaksi (Sederhana).
    *   Kolom: `id`, `car_id`, `buyer_id`, `status`, `transaction_date`.

## 2. Struktur Folder & Tech Stack

*   **Backend**: PHP Native (Tanpa framework berat agar ringan dan sesuai request).
*   **Frontend**: Bootstrap 5 (Responsive & Modern).
*   **Database**: MySQL.
*   **Struktur Folder**:
    ```
    /mokas
    ├── /assets          # CSS, JS, Images (Logo background.png akan diproses di sini)
    ├── /config          # Koneksi Database
    ├── /includes        # Header, Footer, Navbar, Functions
    ├── /uploads         # Folder penyimpanan foto mobil
    ├── index.php        # Halaman Dashboard (Landing Page)
    ├── login.php        # Login
    ├── register.php     # Register
    ├── detail.php       # Detail Mobil
    ├── search.php       # Pencarian
    ├── jual.php         # Halaman Jual Mobil (Seller)
    ├── profile.php      # Halaman Profile
    ├── langganan.php    # Halaman Paket Langganan
    ├── admin_panel.php  # Dashboard Admin
    ├── verifikasi.php   # Dashboard Tim Verifikasi
    └── community.php    # Halaman Komunitas
    ```

## 3. Langkah Implementasi

1.  **Persiapan**: Membuat struktur folder dan file konfigurasi database.
2.  **Database**: Membuat skema database MySQL.
3.  **UI/UX Dasar**: Mengatur layout utama (Header, Footer) menggunakan Bootstrap 5 dan Logo dari `background.png`.
4.  **Autentikasi**: Membuat fitur Login & Register dengan pembagian role (User, Seller, Admin, Verifier).
5.  **Fitur Penjual**: Membuat form "Jual Mobil" dan Upload Foto.
6.  **Fitur Utama (Public)**: Membuat Halaman Dashboard, Search, dan Detail Mobil.
7.  **Fitur Admin & Verifikasi**: Membuat panel sederhana untuk admin dan tim verifikasi menyetujui mobil listing.
8.  **Langganan & Komunitas**: Implementasi halaman paket dan komunitas sederhana.

Apakah Anda setuju dengan rencana struktur dan langkah-langkah ini? Jika ya, saya akan mulai dengan membuat konfigurasi database dan struktur dasar.