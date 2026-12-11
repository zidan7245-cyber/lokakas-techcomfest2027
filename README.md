# LokaKas — Platform Digitalisasi & Analitik Profit UMKM Fesyen Lokal

**Studi Kasus Demo:** DEEPWAVE Streetwear  
**Kompetisi:** Web Application Competition TECHCOMFEST 2027  
**Sub-Tema:** Sub-Tema 2 — Economy & Digital Empowerment (UMKM / Ekonomi Kreatif)  
**Relevansi SDGs:** SDG 8 — *Decent Work and Economic Growth*

---

## Latar Belakang & Solusi

Pelaku UMKM fesyen lokal sering menghadapi tiga hambatan operasional utama: ketergantungan pada komisi *marketplace* yang menggerus margin, pencatatan stok manual yang rawan selisih, serta kurangnya visibilitas atas profit bersih harian karena hanya melihat omzet kotor.

**LokaKas** hadir sebagai aplikasi web *Direct-to-Consumer (D2C)* 0% komisi yang terintegrasi langsung dengan sistem manajemen inventori dan analitik profit bersih bagi pemilik usaha. **DEEPWAVE Streetwear** digunakan sebagai studi kasus demo untuk memperlihatkan alur ujung-ke-ujung antara pengalaman belanja pelanggan dan kontrol operasional pemilik UMKM.

---

## Fitur Utama

### 1. Portal Publik & Pengalaman Pelanggan (Customer)
- **Katalog Digital Real-Time:** Pencarian produk, filter kategori (`T-Shirts`, `Outerwear`, `Pants`, `Accessories`), dan sinkronisasi status ketersediaan stok langsung dari basis data.
- **Checkout Online Terintegrasi:** Pilihan metode pembayaran (`QRIS`, `Transfer Bank`, `COD`), perhitungan total otomatis di server, pengurangan stok atomik (`lockForUpdate`), dan pembuatan kode pesanan unik (`DW-YYYYNNNN`).
- **Verifikasi & Penyimpanan Alamat Otomatis:** Alamat pengiriman dan nomor HP disimpan serta diverifikasi saat pendaftaran atau checkout pertama, lalu terisi otomatis (*pre-filled*) pada transaksi berikutnya (dengan opsi alamat alternatif).
- **Live Order Tracking (4 Tahap):** Halaman `/akun` menampilkan riwayat transaksi beserta indikator progres pengiriman (*Pesanan Diterima* → *Sedang Dikemas* → *Dalam Pengiriman* → *Pesanan Diterima Pembeli*), estimasi tiba, dan detail alamat.
- **Store Locator Interaktif:** Integrasi peta Google Maps dan tautan titik lokasi fisik untuk memperkuat kepercayaan pelanggan terhadap UMKM lokal.

### 2. Backoffice Pemilik UMKM (Admin)
- **Proteksi Akses Berbasis Role (`admin` vs `customer`):** Middleware khusus melindungi seluruh rute `/dashboard` dan `/admin/*`.
- **Dashboard Analitik Profit (SDG 8):** Ringkasan total omzet, **profit bersih** (selisih harga jual dan HPP), total transaksi, grafik perbandingan omzet & profit 7 hari terakhir (Chart.js), serta daftar peringatan stok menipis (`<= 10 pcs`).
- **Kelola Produk & HPP:** CRUD produk lengkap dengan harga modal (HPP), harga jual, margin per item, stok, dan unggah foto produk.
- **Kasir & Manajemen Status Pengiriman:** Pencatatan penjualan manual di gerai serta pembaruan status pengiriman & estimasi tiba yang langsung tersinkronisasi ke halaman `/akun` customer.

---

## Tech Stack

- **Backend:** Laravel 13 (`PHP ^8.3`), Laravel Breeze
- **Frontend:** Blade Templates, Tailwind CSS, Vite, Chart.js
- **Tipografi:** Cormorant Garamond & Plus Jakarta Sans
- **Database:** MySQL (dan SQLite in-memory untuk pengujian PHPUnit)

---

## Panduan Instalasi Lokal

1. **Clone repository dan masuk ke direktori proyek:**
   ```bash
   git clone <URL_REPOSITORY_GITHUB>
   cd lokakas
   ```

2. **Install dependensi PHP dan Node.js:**
   ```bash
   composer install
   npm install
   ```

3. **Salin konfigurasi environment dan buat `APP_KEY`:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Sesuaikan konfigurasi database MySQL & akun admin seeder di `.env`:**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=lokakas
   DB_USERNAME=root
   DB_PASSWORD=

   ADMIN_NAME="Jidan"
   ADMIN_EMAIL="admin@lokakas.com"
   ADMIN_PASSWORD="lokakas2027"
   ```

5. **Jalankan migrasi, seeder, storage link, dan build aset frontend:**
   ```bash
   php artisan storage:link
   php artisan migrate:fresh --seed
   npm run build
   ```

6. **Jalankan server pengembangan:**
   ```bash
   composer run dev
   ```
   Akses aplikasi di `http://localhost:8000`.

---

## Panduan Pengujian (Untuk Dewan Juri)

### Akses Akun Admin (Backoffice)
Jika menggunakan nilai default dari `.env.example`:
- **Email:** `admin@lokakas.com`
- **Password:** `lokakas2027`
*(Atau sesuaikan dengan nilai `ADMIN_EMAIL` dan `ADMIN_PASSWORD` pada environment hosting).*

### Skenario Alur Utama
1. Buka `/` untuk menjelajahi katalog **DEEPWAVE Streetwear** dan **Store Locator**.
2. Buka `/register` untuk mendaftar sebagai **customer** baru (otomatis menyimpan dan memverifikasi alamat pengiriman).
3. Pilih produk lalu klik **BELI SEKARANG** untuk mencoba **Checkout Online** dengan alamat terisi otomatis.
4. Setelah konfirmasi, sistem mengarahkan ke `/akun` dengan status awal **Sedang Dikemas**.
5. Login sebagai **Admin** ke `/dashboard` untuk melihat **Analitik Profit Bersih**, lalu buka `/admin/transactions` untuk mengubah status pesanan ke **Dalam Pengiriman**.
6. Kembali ke `/akun` customer untuk melihat status pengiriman berubah secara langsung.

---

## Pengujian Otomatis

Jalankan seluruh *feature & unit test* dengan perintah:
```bash
php artisan test
```
