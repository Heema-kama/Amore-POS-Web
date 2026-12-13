# Amore POS - Web Pembeli

Sistem pemesanan mandiri untuk pelanggan Mie Ayam & Bakso Amore.

## Cara Instalasi
1. Jalankan `composer install` di root folder `pesan_web`.
2. Letakkan file `serviceaccount.json` di folder `secrets/`.
3. Salin `.env.example` ke `.env` dan isi `FIREBASE_PROJECT_ID`.
4. Sesuaikan `BASE_URL` di `views/config.php`.
5. Buka `http://localhost/pesan_web/public` di browser HP.

## Alur
- Pembeli input nama -> pilih menu -> checkout.
- Data masuk ke Firestore koleksi `pesanan` dengan status `Menunggu Konfirmasi`.
- Kasir melihat pesanan di aplikasi POS utama.