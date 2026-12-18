# Panduan Lengkap & Penjelasan Sistem Website LokaKas (DEEPWAVE Streetwear)

Dokumen ini disusun khusus untuk mempermudah kamu menjelaskan keseluruhan konsep, alur fitur, tampilan, hingga arsitektur kode **LokaKas** saat rekaman **Video Demo** maupun saat **Presentasi & Tanya-Jawab Dewan Juri Techcomfest 2027**.

---

## 1. Gambaran Umum Proyek (Elevator Pitch 30 Detik)

- **Nama Platform:** **LokaKas** (*Lokal Kas & Katalog*)
- **Studi Kasus Demo:** **DEEPWAVE Streetwear** (UMKM fesyen lokal di Bandar Lampung)
- **Bidang & Sub-Tema Lomba:** Web Application Competition TECHCOMFEST 2027 — **Sub-Tema 2: Economy & Digital Empowerment (UMKM / Ekonomi Kreatif)**
- **Fokus SDGs:** **SDG 8 — Decent Work and Economic Growth** (*Pekerjaan Layak dan Pertumbuhan Ekonomi*)

> **Kalimat Pembuka Singkat (Siap Diucapkan):**
> *"LokaKas adalah platform web Direct-to-Consumer (D2C) 0% komisi yang terintegrasi langsung dengan manajemen stok, kasir gerai, pelacakan pengiriman, dan analitik profit bersih untuk UMKM fesyen lokal. Kami menggunakan DEEPWAVE Streetwear sebagai studi kasus demo untuk menunjukkan bagaimana UMKM lokal bisa memiliki kanal penjualan berkelas internasional sekaligus memantau keuntungan bersih secara akurat demi mendukung SDG 8."*

---

## 2. Masalah UMKM yang Diselesaikan vs Solusi LokaKas

| Masalah Nyata UMKM Fesyen Lokal | Solusi yang Dibangun di LokaKas |
| :--- | :--- |
| **Potongan komisi marketplace tinggi (6%–15%)** sehingga margin keuntungan pelaku UMKM tergerus. | **Website D2C Mandiri (0% Komisi):** Pelanggan membeli langsung di website brand tanpa perantara. |
| **Hanya mencatat uang masuk (omzet)** tanpa tahu berapa **keuntungan bersih** sebenarnya setelah dikurangi modal (HPP). | **Analitik Profit Bersih Otomatis:** Setiap produk menyimpan HPP & Harga Jual; sistem menghitung profit bersih otomatis di setiap transaksi dan menampilkannya di grafik 7 hari. |
| **Stok online dan penjualan toko fisik sering bentrok** atau minus saat pembeli ramai. | **Stok Terpadu & Penguncian Atomik (`lockForUpdate`):** Checkout online dan kasir toko fisik memotong stok dari satu database yang sama secara aman. |
| **Proses pesan manual via chat berulang-ulang** (tanya stok, ketik alamat berulang, tanya status paket). | **Smart Checkout & Live Order Tracking 4 Tahap:** Alamat customer otomatis tersimpan/terverifikasi dan status pengiriman bisa dipantau langsung di halaman akun. |
| **Tampilan web UMKM sering kaku/generik** sehingga kalah bersaing secara branding. | **Desain Luxury Editorial:** Mengangkat citra produk lokal dengan tata letak editorial modern, kontras tinggi, dan Store Locator interaktif. |

---

## 3. Penjelasan Lengkap Seluruh Isi & Halaman Website

Website ini dibagi menjadi **2 peran pengguna (Role)** yang dipisahkan secara ketat: **Pelanggan (`customer`)** dan **Pemilik Toko (`admin`)**.

---

### A. Sisi Publik & Pelanggan (`Customer`)

#### 1. Halaman Beranda & Katalog Utama (`/`)
File tampilan: `resources/views/catalog/index.blade.php`
- **Navbar Pintar (`catalog/partials/navbar.blade.php`):**
  - Menampilkan logo resmi **DEEPWAVE / LokaKas Studio** dan kolom pencarian cepat.
  - Tombol kanan menyesuaikan status login secara otomatis:
    - Belum login (Tamu): muncul tombol **Masuk** dan **Daftar**.
    - Login sebagai `customer`: muncul **Nama User**, tombol **Akun Saya**, dan **Logout**.
    - Login sebagai `admin`: muncul tombol **Dashboard Admin**.
- **Hero Campaign Editorial:**
  - Menampilkan foto kampanye *vintage editorial*, label **LokaKas · Techcomfest 2027 · SDG 8**, judul utama *"Digitalisasi & Analitik Profit UMKM Lokal"*, serta tombol navigasi cepat ke **Jelajahi Koleksi** dan **Editorial Lookbook**.
- **Strip 3 Pilar Solusi SDG 8:**
  - Menjelaskan secara ringkas 3 nilai utama aplikasi tepat di bawah hero: **01 · D2C 0% Komisi**, **02 · Stok & Tracking Real-Time**, dan **03 · Analitik Profit Bersih**.
- **Editorial Lookbook (`#lookbook`):**
  - Dua kartu visual kurasi koleksi (*Archive 01 · Outerwear* dan *Archive 02 · Street Essential*) yang jika diklik langsung memfilter produk berdasarkan kategorinya.
- **Filter Kategori & Grid Produk (`#koleksi`):**
  - Tab filter kategori (*Semua Koleksi*, *T-Shirts*, *Outerwear*, *Pants*, *Accessories*) dan pencarian kata kunci.
  - Setiap kartu produk menampilkan foto rasio potret `4:5`, kategori, nama produk dengan font serif elegan (*Cormorant Garamond*), harga dengan angka sejajar (`tabular-nums`), serta label otomatis **Stok Habis** bila stok mencapai `0`.
- **Footer Hitam Elegan & Store Locator (`components/public-footer.blade.php`):**
  - Bagian transisi putih *"Kunjungi Store Kami"* diikuti blok utama hitam pekat 3 kolom: **Layanan Pelanggan**, **Tentang Platform (SDG 8)**, dan **Store Locator** lengkap dengan alamat fisik, **peta Google Maps interaktif**, serta tombol **Buka Titik Lokasi**.

#### 2. Halaman Detail Produk & Modal Checkout Online (`/produk/{id}`)
File tampilan: `resources/views/catalog/show.blade.php`
- **Tata Letak Split 50:50:** Foto produk besar di sisi kiri; informasi kategori, nama, harga, sisa stok real-time (`Tersedia · X pcs`), dan deskripsi bahan di sisi kanan.
- **Alur Tombol Utama `BELI SEKARANG`:**
  - Jika pengunjung **belum login**, tombol otomatis mengarahkan ke halaman `/login`.
  - Jika stok `0`, tombol berubah menjadi nonaktif (`STOK SEDANG HABIS`).
  - Jika **sudah login**, klik `BELI SEKARANG` membuka **Modal Checkout Online**:
    1. **Jumlah pembelian** (dibatasi maksimal sesuai sisa stok).
    2. **Pre-fill Alamat Terverifikasi Otomatis:** Jika akun sudah punya alamat terverifikasi, sistem langsung menampilkan ringkasan nomor HP & alamat tersimpan (tanpa perlu ketik ulang), disertai opsi **"Gunakan alamat lain"** bila ingin mengirim ke lokasi berbeda. Jika akun belum punya alamat, alamat yang diketik saat checkout otomatis disimpan & diverifikasi ke profilnya.
    3. **Metode Pembayaran:** Pilihan `QRIS`, `Transfer Bank`, atau `COD`.
    4. **Kalkulasi Total Real-Time:** Total harga langsung dihitung otomatis saat jumlah diubah, dan dihitung ulang secara aman di server saat tombol **KONFIRMASI PESANAN** ditekan.
- **Layanan Bantuan (*Client Services*):** Tautan teks halus di bawah tombol utama menuju WhatsApp toko khusus untuk konsultasi ukuran/bantuan (bukan jalur checkout manual).
- **Koleksi Terkait:** Menampilkan hingga 4 produk lain dari kategori yang sama di bagian bawah.

#### 3. Halaman Login & Registrasi (`/login` & `/register`)
File tampilan: `resources/views/layouts/guest.blade.php`, `auth/login.blade.php`, `auth/register.blade.php`
- Menggunakan tampilan *split-screen*: visual editorial + misi SDG 8 di panel kiri, form bersih tanpa logo bawaan Laravel di panel kanan.
- **Registrasi Sekaligus Verifikasi Alamat:** Saat mendaftar di `/register`, pelanggan mengisi Nama, Email, Nomor WhatsApp/HP, Alamat Lengkap, Kota/Kecamatan, Kode Pos, dan Password. Sistem otomatis menetapkan `role = 'customer'` dan menandai `address_verified_at` pada saat itu juga.
- **Redirect Sesuai Role:** Setelah login, `admin` otomatis diarahkan ke `/dashboard`, sedangkan `customer` diarahkan kembali ke katalog `/`.

#### 4. Halaman Akun Pelanggan & Live Order Tracking (`/akun`)
File tampilan: `resources/views/catalog/account.blade.php`
- **Profil & 3 Kartu Ringkasan:** Menampilkan identitas akun, **Total Pesanan**, **Total Item**, dan **Total Belanja** pelanggan tersebut.
- **Kartu Alamat Pengiriman Utama:** Menampilkan badge status **ALAMAT TERVERIFIKASI** (atau peringatan jika belum lengkap) beserta form langsung untuk memperbarui nomor HP, kota, kode pos, dan alamat lengkap (`PATCH /akun/alamat`).
- **Riwayat & Live Order Tracking Stepper (4 Tahap Visual):**
  - Setiap pesanan menampilkan kode unik (`DW-20260001`), waktu pemesanan, estimasi tiba, foto & nama produk, jumlah, total bayar, metode pembayaran, dan alamat tujuan.
  - Dilengkapi indikator progres 4 tahap:
    1. **Pesanan Diterima** (`menunggu`)
    2. **Sedang Dikemas** (`dikemas` — status awal otomatis setelah checkout)
    3. **Dalam Pengiriman** (`dikirim`)
    4. **Pesanan Diterima Pembeli** (`diterima`)

---

### B. Sisi Backoffice Pemilik UMKM (`Admin`)

Seluruh halaman ini dilindungi middleware `['auth', 'admin']`. Jika `customer` biasa mencoba mengakses URL `/dashboard` atau `/admin/*`, sistem langsung menolak dan mengembalikan ke halaman katalog `/` dengan pesan peringatan.

#### 1. Dashboard Ringkasan Bisnis & Analitik Profit (`/dashboard`)
File tampilan: `resources/views/admin/dashboard.blade.php`
- **4 Kartu Metrik Utama:**
  1. **Total Omzet:** Akumulasi seluruh pendapatan kotor.
  2. **Profit Bersih (Kartu Hitam Utama):** Akumulasi keuntungan riil (`(Harga Jual - HPP) × Jumlah`).
  3. **Total Transaksi:** Jumlah pesanan yang masuk (baik dari checkout online maupun kasir toko).
  4. **Total Koleksi:** Jumlah SKU produk aktif di katalog.
- **Grafik Perbandingan Omzet & Profit Bersih (`Chart.js`):** Grafik batang yang membandingkan omzet kotor dan profit bersih selama **7 hari transaksi terakhir** secara kronologis.
- **Panel Peringatan "Stok Perlu Restock":** Otomatis mendeteksi dan mengurutkan produk yang stoknya menipis (`<= 10 pcs`) agar pemilik UMKM tahu barang mana yang harus segera diproduksi ulang.
- **Tabel 5 Transaksi Terbaru:** Memantau pesanan terakhir lengkap dengan nominal omzet dan profit per transaksi.

#### 2. Halaman Kelola Produk & HPP (`/admin/products`)
File tampilan: `resources/views/admin/products/index.blade.php`, `create.blade.php`, `edit.blade.php`
- Menampilkan tabel seluruh produk beserta foto, kategori, **HPP (Modal)**, **Harga Jual**, **Margin Bersih per Pcs** (`+Rp ...`), dan sisa stok.
- **Tambah & Edit Produk:** Pemilik usaha dapat mengunggah foto produk (`JPG/PNG/WEBP`, maks. 2MB), mengubah stok, serta mengatur HPP dan Harga Jual (dilengkapi validasi server agar **harga jual tidak boleh lebih rendah dari HPP**).
- **Hapus Produk:** Otomatis menghapus file foto terkait dari penyimpanan agar tidak menumpuk sampah file.

#### 3. Halaman Kasir Gerai & Kontrol Pengiriman (`/admin/transactions`)
File tampilan: `resources/views/admin/transactions/index.blade.php`
- **Kolom Kiri — Form Kasir Toko Fisik (POS):**
  - Digunakan saat ada pembeli datang langsung ke gerai fisik.
  - Admin memilih produk (hanya produk dengan stok `> 0` yang muncul), opsional menautkan ke akun customer terdaftar, dan mengisi jumlah beli.
  - Sebelum disimpan, muncul **Estimasi Omzet** dan **Estimasi Profit Bersih** secara otomatis. Saat disimpan, stok produk langsung berkurang.
- **Kolom Kanan — Riwayat Penjualan & Update Tracking Pengiriman:**
  - Menampilkan kode pesanan (`DW-...`), waktu, nama pelanggan, metode bayar, alamat pengiriman, produk, qty, omzet, dan profit.
  - **Kontrol Live Tracking:** Di setiap baris pesanan terdapat dropdown **Status Pesanan** (*Pesanan Diterima / Sedang Dikemas / Dalam Pengiriman / Pesanan Diterima Pembeli*) dan kolom **Estimasi Tiba** + tombol **Simpan**. Begitu Admin klik Simpan, halaman `/akun` milik customer berubah seketika!
  - **Tombol Batal Transaksi:** Jika pesanan dibatalkan, sistem otomatis **mengembalikan jumlah stok produk** ke semula di dalam database transaction.

---

## 4. Penjelasan Teknis & Kode Sumber (Untuk Verifikasi Juri)

Sesuai **Rulebook G.6**, peserta wajib memahami arsitektur kodenya. Berikut peta singkat kode inti aplikasi ini:

### Teknologi yang Digunakan
- **Framework Backend:** Laravel 13 (`PHP 8.3+`) + Laravel Breeze (autentikasi).
- **Frontend & Styling:** Blade Templates, Tailwind CSS, Vite, Google Fonts (*Cormorant Garamond* & *Plus Jakarta Sans*), Chart.js.
- **Database:** MySQL (4 tabel utama aplikasi: `users`, `categories`, `products`, `transactions`).

### Struktur Database & Relasi
1. **`users`**: Menyimpan data akun, `role` (`admin` / `customer`), serta alamat terverifikasi (`phone`, `address`, `city`, `postal_code`, `address_verified_at`). Relasi: `hasMany(Transaction)`.
2. **`categories`**: Kategori koleksi (`name`, `slug`). Relasi: `hasMany(Product)`.
3. **`products`**: Menyimpan `category_id`, `name`, `description`, `cost_price` (HPP), `selling_price`, `stock`, `image`. Relasi: `belongsTo(Category)`, `hasMany(Transaction)`.
4. **`transactions`**: Menyimpan `order_code` unik, `product_id`, `user_id` (nullable), `customer_name`, `shipping_address`, `payment_method`, `quantity`, `total_price`, `total_profit`, `status`, `estimated_arrival`.

### File Kode Paling Penting yang Perlu Kamu Ketahui
- `app/Http/Middleware/AdminMiddleware.php` — Mengecek apakah `$request->user()->role === 'admin'`. Didaftarkan dengan alias `'admin'` di `bootstrap/app.php`.
- `app/Http/Controllers/CheckoutController.php` — Menangani `POST /checkout/{product}`. Menggunakan `DB::transaction()` dan `Product::lockForUpdate()` untuk mengunci baris produk saat stok dicek & dikurangi, menghitung `total_price` dan `total_profit` murni di server (tidak bisa dimanipulasi dari browser), menyimpan alamat jika belum terverifikasi, serta membuat kode pesanan lewat `Transaction::generateOrderCode()`.
- `app/Http/Controllers/CustomerAccountController.php` — Menampilkan halaman `/akun` (ringkasan belanja & riwayat pesanan milik user yang login) serta menangani `PATCH /akun/alamat` untuk pembaruan & verifikasi alamat.
- `app/Http/Controllers/Admin/DashboardController.php` — Menghitung agregat `SUM(total_price)`, `SUM(total_profit)`, produk stok `<= 10`, dan rekap grafik omzet vs profit 7 hari transaksi terakhir.
- `app/Http/Controllers/Admin/ProductController.php` — CRUD produk, validasi `selling_price >= cost_price`, dan pengelolaan upload foto di `storage/app/public/products`.
- `app/Http/Controllers/Admin/TransactionController.php` — Pencatatan kasir manual (`store`), update status & estimasi pengiriman (`update`), serta pembatalan transaksi yang mengembalikan stok (`destroy`).
- `tests/Feature/RoleAccessAndAccountTest.php` — Pengujian otomatis PHPUnit (total **33 test** di proyek) yang memverifikasi hak akses role, alur checkout, pengurangan stok, verifikasi alamat, dan perubahan status tracking.

---

## 5. Urutan Alur Demo Terbaik (3–5 Menit untuk Video Demo & Presentasi)

Gunakan urutan ini agar penjelasanmu runtut, tajam, dan mencakup 100% indikator penilaian juri:

1. **Pembukaan & Konteks SDG 8 (30 detik)**
   - Tampilkan halaman utama (`/`). Jelaskan masalah UMKM lokal (potongan komisi marketplace, stok manual, tidak tahu profit bersih) dan perkenalkan **LokaKas** dengan studi kasus **DEEPWAVE Streetwear**.
2. **Eksplorasi Katalog Editorial & Store Locator (45 detik)**
   - Scroll perlahan dari Hero → 3 Pilar SDG 8 → Editorial Lookbook → klik filter kategori / cari produk → tunjukkan Footer Hitam & peta **Store Locator Google Maps**.
3. **Registrasi Customer & Verifikasi Alamat Otomatis (45 detik)**
   - Klik **Daftar** (`/register`), isi data customer baru beserta nomor HP & alamat lengkap. Tunjukkan bahwa setelah daftar, alamat langsung berstatus **ALAMAT TERVERIFIKASI**.
4. **Checkout Online Tanpa Ketik Ulang Alamat (45 detik)**
   - Buka salah satu produk → klik **BELI SEKARANG** → tunjukkan alamat sudah otomatis terisi (*pre-filled*), pilih jumlah `2 pcs` dan metode `QRIS`, klik **KONFIRMASI PESANAN**.
5. **Live Order Tracking di Halaman Customer (30 detik)**
   - Setelah otomatis masuk ke `/akun`, tunjukkan kode pesanan `DW-...` dan **Stepper 4 Tahap** yang berada pada tahap **Sedang Dikemas**.
6. **Dashboard Profit & Update Pengiriman oleh Admin (1 menit)**
   - Logout (atau buka jendela incognito), login sebagai **Admin**:
     - **Email:** `admin@lokakas.com`
     - **Password:** `admin123`
   - Tunjukkan `/dashboard`: **Total Omzet**, **Profit Bersih** yang otomatis bertambah dari pesanan tadi, **Grafik 7 Hari**, dan **Stok Perlu Restock**.
   - Masuk ke **Kelola Produk** sebentar untuk memperlihatkan kolom **HPP vs Harga Jual & Margin/Pcs**.
   - Masuk ke **Kasir & Transaksi** (`/admin/transactions`), ubah status pesanan tadi menjadi **Dalam Pengiriman** dengan estimasi `"Besok, 16.00 WIB"`, klik **Simpan**.
7. **Penutup — Pembuktian Real-Time di Akun Customer (20 detik)**
   - Refresh halaman `/akun` milik customer, tunjukkan bahwa stepper langsung berpindah ke tahap **3. Dalam Pengiriman** beserta estimasi tiba terbaru. Tutup dengan kesimpulan dampak LokaKas bagi kemandirian digital UMKM Indonesia (SDG 8).

---

## 6. Antisipasi Pertanyaan Juri & Kunci Jawabannya

1. **"Apa bedanya LokaKas dengan toko online / e-commerce biasa?"**
   - *Jawaban:* E-commerce biasa hanya fokus pada transaksi jual-beli di sisi pembeli. LokaKas dibangun khusus untuk **kesehatan bisnis UMKM (SDG 8)**: menyatukan penjualan online D2C **0% komisi** dan **kasir fisik (POS)** dalam satu stok terpadu, serta otomatis menghitung **HPP dan Profit Bersih** real-time — sehingga pemilik UMKM tahu keuntungan bersihnya, bukan sekadar omzet kotor.
2. **"Bagaimana kalau ada dua pembeli menekan tombol konfirmasi di detik yang sama saat stok tinggal 1?"**
   - *Jawaban:* Di `CheckoutController`, proses pengecekan dan pemotongan stok dibungkus dalam `DB::transaction()` menggunakan `Product::lockForUpdate()`. Baris produk di database dikunci sampai transaksi pertama selesai, sehingga pembeli kedua otomatis mendapat pesan stok tidak mencukupi dan stok tidak akan pernah minus (*anti-overselling*).
3. **"Apakah total harga bisa dimanipulasi oleh pembeli lewat Inspect Element di browser?"**
   - *Jawaban:* Tidak bisa. JavaScript di browser hanya untuk menampilkan pratinjau total bagi pengguna, sedangkan saat form dikirim ke server, `CheckoutController` hanya menerima `product_id` dan `quantity`, lalu mengambil `selling_price` serta `cost_price` asli langsung dari database MySQL untuk menghitung `total_price` dan `total_profit`.
4. **"Kenapa ada nama DEEPWAVE Streetwear? Apakah ini promosi brand?"**
   - *Jawaban:* Bukan promosi komersial. **LokaKas** adalah sistem/platform aplikasinya, sedangkan **DEEPWAVE Streetwear** adalah *demo store* (studi kasus UMKM fesyen lokal) agar seluruh fitur katalog, checkout, pelacakan pengiriman, dan analitik profit bisa didemonstrasikan secara nyata dari ujung ke ujung.
