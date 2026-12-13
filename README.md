# Amore POS - Web Pembeli

Web pemesanan mandiri untuk pelanggan Mie Ayam & Bakso Amore. Pelanggan dapat mencari menu, memilih jumlah porsi, mengirim pesanan, dan melacak status pesanan secara langsung dari smartphone atau perangkat lain.

Aplikasi ini bekerja bersama Google Cloud Firestore sebagai sumber data menu, pengaturan toko, dan pesanan.

## Fitur Utama

- Tampilan menu responsif untuk perangkat mobile dan desktop.
- Pencarian menu dan penyaringan berdasarkan kategori.
- Keranjang belanja dengan penyimpanan lokal di browser.
- Sinkronisasi daftar menu dan stok setiap beberapa detik.
- Pemilihan nama pemesan yang disimpan di `localStorage`.
- Checkout dengan validasi toko, menu aktif, jumlah item, dan stok.
- Pencatatan pesanan ke Firestore dalam satu transaksi.
- Pelacakan pesanan berdasarkan nama pembeli.
- Pembaruan status pesanan otomatis setiap beberapa detik.
- Halaman diagnosis Firestore khusus localhost.
- Pembatasan percobaan checkout berdasarkan alamat IP.

## Teknologi

| Bagian | Teknologi |
|---|---|
| Backend | PHP 8+ |
| Database | Google Cloud Firestore |
| Dependensi PHP | `google/cloud-firestore` |
| Frontend | HTML, Tailwind CSS, Alpine.js |
| Penyimpanan browser | `localStorage` |
| Penyimpanan limiter | File JSON di `storage/ratelimit/` |

Frontend menggunakan Tailwind CSS dan Alpine.js melalui CDN. Tidak diperlukan proses build frontend untuk menjalankan aplikasi.

## Struktur Folder

```text
pesan_web_ori/
├── public/
│   ├── index.php          # Halaman pilihan dan pencarian menu
│   ├── status.php         # Halaman pelacakan pesanan
│   ├── cek.php            # Halaman diagnosis Firestore untuk localhost
│   ├── menu.php           # Alias/redirect ke halaman menu
│   ├── keranjang.php      # Alias/redirect membuka keranjang
│   ├── api/
│   │   ├── menu.php       # API daftar menu aktif
│   │   ├── pesan.php      # Endpoint checkout
│   │   ├── status.php     # API status pesanan
│   │   └── foto.php       # Penyajian foto menu berbasis data atau base64
│   └── assets/            # CSS, JavaScript, dan aset publik
├── src/
│   ├── firestore.php      # Inisialisasi Firebase/Firestore
│   ├── menuservice.php    # Pengambilan menu aktif
│   ├── menuhelper.php     # Deteksi field stok/foto dan normalisasi menu
│   ├── pengaturanservice.php
│   ├── pesananservice.php # Validasi dan pembuatan pesanan
│   ├── ratelimiter.php    # Pembatasan checkout
│   └── helpers.php        # Format rupiah dan sanitasi input
├── views/                 # Komponen dan konfigurasi tampilan
├── secrets/               # Folder kredensial Google (tidak boleh dipublikasikan)
├── storage/ratelimit/     # Data pembatasan checkout
├── composer.json
├── composer.lock
└── .env
```

## Persyaratan

- PHP 8 atau lebih baru.
- Ekstensi PHP yang dibutuhkan oleh Google Cloud SDK dan Composer.
- Composer 2.
- Google Cloud Project/Firebase project dengan Firestore aktif.
- Service account Google Cloud yang memiliki izin membaca dan menulis Firestore.
- Web server yang dapat melayani folder `public/`.

Untuk penggunaan lokal, PHP `8.2+` dan ekstensi sesuai `composer` umumnya sudah memadai. Pastikan lingkungan PHP mendukung koneksi HTTPS ke Google Cloud.

## Instalasi

1. Masuk ke folder proyek:

   ```powershell
   cd D:\PROJECT\latihan\pesan_web_ori
   ```

2. Pasang dependensi Composer:

   ```powershell
   composer install
   ```

3. Buat service account credential:

   - Buka Firebase Console atau Google Cloud Console.
   - Masuk ke Project Settings > Service Accounts.
   - Buat/generate private key dalam format JSON.
   - Simpan file sebagai `secrets/serviceaccount.json`.

4. Buat atau perbarui `.env` di root proyek:

   ```dotenv
   FIREBASE_PROJECT_ID=nama-project-id
   ```

   `FIREBASE_PROJECT_ID` boleh dikosongkan; jika kosong, proyek akan dicoba diambil dari `project_id` di `secrets/serviceaccount.json`.

5. Pastikan Firestore dan service account memiliki koleksi serta izin yang sesuai.

## Menjalankan Secara Lokal

Jalankan PHP development server dengan document root `public/`:

```powershell
php -S localhost:8000 -t public
```

Buka:

- Menu: `http://localhost:8000/index.php`
- Pesanan saya: `http://localhost:8000/status.php`
- Diagnosis: `http://localhost:8000/cek.php`

Halaman `cek.php` hanya dapat diakses dari `127.0.0.1` atau `::1`.

Untuk Laragon, Apache, atau Nginx, arahkan virtual host/document root ke folder `public/`. Versi lama yang menempatkan aplikasi di subfolder akan dihitung sebagai `BASE_URL` berdasarkan `HTTP_HOST` dan `SCRIPT_NAME`.

## Konfigurasi Firestore

### Koleksi `menus`

Setiap dokumen menu sebaiknya memiliki data berikut:

```text
nama         : string
harga_jual   : number
kategori     : string
is_active    : boolean atau number
stok_porsi   : number (opsional)
foto         : URL, base64, atau nama/path foto (opsional)
```

Aplikasi dapat mendeteksi beberapa nama field stok alternatif, antara lain `stok`, `stock`, `stok_tersedia`, `porsi_tersedia`, dan `sisa_porsi`.

Untuk foto, aplikasi mendukung:

- URL `http://` atau `https://`.
- Data URI/base64.
- Path file lokal di folder `public/`.
- Firebase Storage path `gs://bucket/path`.
- Firebase Storage bucket yang dikonfigurasi melalui `.env`.

Menu dianggap aktif jika field `is_active` tidak ada atau bernilai `1/true`; jika ada dan bernilai `0/false`, menu tidak ditampilkan.

### Koleksi `pengaturan`, dokumen `toko`

```text
nama_toko     : string
alamat        : string
no_telp       : string
pajak         : number (persentase)
biaya_layanan : number
status_buka   : boolean
```

Jika dokumen tidak ditemukan, aplikasi memakai nilai default: toko buka, pajak `0`, dan biaya layanan `0`.

### Koleksi `pesanan`

Checkout membuat dokumen baru dengan format:

```text
nama_pembeli
items
  - menu_id
  - nama
  - harga
  - qty
  - subtotal
subtotal
pajak
biaya_layanan
total
status
waktu
sumber
```

Status awal adalah `Menunggu Konfirmasi`. Halaman pelacakan membaca pesanan milik nama pembeli yang dimasukkan dan menampilkan maksimal 20 pesanan dalam 24 jam terakhir.

Status pesanan dan pembayaran dapat diperbarui oleh aplikasi POS kasir. Halaman web mengenali kata kunci seperti `Menunggu Konfirmasi`, `Diterima`, `Memasak`, `Pesanan jadi`, `Pembayaran`, `Lunas`, dan `Batal`.

## API Internal

| Endpoint | Method | Fungsi |
|---|---|---|
| `/api/menu.php` | `GET` | Mengembalikan daftar menu aktif dalam format JSON |
| `/api/pesan.php` | `POST` | Membuat pesanan baru |
| `/api/status.php?nama=<nama>` | `GET` | Mengambil pesanan 24 jam terakhir berdasarkan nama |
| `/api/foto.php?id=<menu-id>` | `GET` | Mengirim foto base64/menu sebagai respons gambar |

Contoh request checkout:

```json
{
  "nama": "Budi",
  "items": [
    {
      "id": "MENU_DOC_ID",
      "nama": "Mie Ayam",
      "harga": 15000,
      "qty": 2
    }
  ]
}
```

## Rate Limiting Checkout

Checkout dibatasi maksimal 3 percobaan dari satu IP dalam 60 detik. Data limiter disimpan pada `storage/ratelimit/<hash-ip-action>.json`.

Pada pencatatan pesanan, stok saat ini divalidasi dalam Firestore transaction. Pengurangan stok nyata dikendalikan oleh konstanta `KURANGI_STOK_SAAT_PESAN` di `src/pesananservice.php`; nilai saat ini adalah `false`, sehingga pesanan tidak mengurangi stok secara otomatis sampai perilaku tersebut diaktifkan secara sengaja.

## Keamanan dan Deployment

- Jangan membagikan atau mengunggah `secrets/serviceaccount.json`.
- Jangan menaruh private key atau credential sensitif di `.env`.
- Tambahkan `.env`, `secrets/`, `storage/ratelimit/`, dan `vendor/` ke `.gitignore` jika belum dikecualikan dalam lingkungan deployment.
- Gunakan HTTPS pada deployment produksi.
- Batasi service account hanya pada akses Firestore yang diperlukan.
- Pertimbangkan replikasi rate limiter ke Redis/database dan validasi identitas/pembeli yang lebih kuat sebelum deployment berskala besar.
- Web server harus memberi hak tulis pada `storage/ratelimit/`.

## Troubleshooting

### `File serviceaccount.json tidak ditemukan`

Pastikan file berada tepat di `secrets/serviceaccount.json` dan nama file tidak berubah.

### `FIREBASE_PROJECT_ID` atau project tidak terbaca

Periksa format `.env` dan pastikan kunci `FIREBASE_PROJECT_ID` sudah diisi tanpa tanda kutip.

### Menu tidak tampil

Periksa:

- Koleksi Firestore bernama `menus`.
- Dokumen memiliki field `nama` dan `harga_jual`.
- Field `is_active` tidak bernilai `false` atau `0`.
- Service account memiliki izin membaca koleksi.

### Status pesanan tidak muncul

Pastikan field `nama_pembeli` pada dokumen Firestore persis sama dengan nama yang dicari dan pesanan berusia kurang dari 24 jam.

### Foto tidak tampil

Gunakan URL publik, file yang tersedia di `public/`, data URI/base64, atau `gs://` path yang dapat diakses. Gunakan halaman `/cek.php` dari localhost untuk melihat field foto yang terdeteksi dan hasil diagnosis.
