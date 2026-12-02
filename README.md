## 1. Ringkasan

**Kedai Kopi Senja** adalah sistem untuk kafe satu outlet yang dimiliki oleh Kak Rani. Sebelumnya pesanan ditulis di kertas, stok baru dihitung setelah kedai tutup, dan harga bahan yang berubah-ubah membuat laba per menu tidak jelas.

Sistem ini dipakai untuk 3 peran:

| Peran | Platform | Tugas |
|---|---|---|
| **Kasir** | Web | Membuat pesanan, mengubah status, membatalkan pesanan (hanya saat Baru), melihat daftar menu (tanpa resep, HPP, margin), mereset password pelanggan |
| **Manajer** | Web | Mengelola menu (termasuk menonaktifkan), resep, bahan, batas minimum, stok masuk, serta melihat laporan, HPP, dan margin |
| **Pelanggan** | APK Android | Mendaftar sendiri, memesan dengan memilih nomor meja, memantau status dan struk pesanannya sendiri (**tidak sempat diimplementasikan**) | 

Alur kerja yang dibangun:
1. Manajer mengatur bahan, menu, dan resep (takaran per bahan).
2. Saat pesanan dibuat (oleh Kasir atau Pelanggan), stok bahan terpotong otomatis sebesar takaran resep × jumlah porsi. Bila stok tidak cukup, pesanan ditolak dan bahan yang kurang akan ditampilkan.
3. Pesanan berjalan Baru - Diproses - Selesai. Pembatalan hanya oleh Kasir saat status Baru, dan stok dikembalikan.
4. Struk menampilkan subtotal, service 5%, pajak 10%, dan total. Angka struk disimpan saat pesanan dibuat sehingga tidak berubah walau harga menu diubah.
5. Harga bahan diambil dari layanan Supplier untuk menghitung HPP dan margin. Bila layanan mati, sistem memakai harga terakhir beserta tanggal pembaruannya.



## 2. Teknologi

| Bagian | Teknologi | Alasan |
|---|---|---|
| Web | PHP 8.5, Laravel 13, Blade | Routing, validasi, Eloquent, dan transaksi database tersedia lengkap |
| Database | MySQL | Mendukung transaksi dan `lockForUpdate`, sehingga stok aman saat ada pesanan bersamaan |
| Tampilan | Tailwind CSS dan Flowbite | Tampilan desktop yang rapi dan cepat dibuat |
| Integrasi | HTTP client Laravel (timeout dan retry) | Memanggil layanan Supplier dan menangani layanan yang mati |


## 3. Cara menjalankan server

Untuk **Windows**. Persyaratan: PHP 8.5, Composer, dan MySQL.

```
composer install
npm install
copy .env.example .env
php artisan key:generate
```

1. Buat database kosong bernama kopi-senja di MySQL.
2. Ubah .env:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=kopi-senja
   DB_USERNAME=(user MySQL)
   DB_PASSWORD=(password MySQL)
   APP_TIMEZONE=Asia/Jakarta
   ```
3. Isi alamat layanan supplier, API key, dan konfigurasi Mailpit di .env:
    ```
    SUPPLIER_BASE_URL=(alamat layanan dari soal)
    SUPPLIER_API_KEY=(API key dari soal)
    SUPPLIER_API_KEY_HEADER=X-API-Key
    SUPPLIER_TIMEOUT=5

    MAIL_MAILER=smtp
    MAIL_HOST=127.0.0.1
    MAIL_PORT=1025
    MAIL_USERNAME=null
    MAIL_PASSWORD=null
    MAIL_FROM_ADDRESS="noreply@kedaisenja.test"
    MAIL_FROM_NAME="Kedai Kopi Senja"
   ```
   Untuk menguji pengiriman email lokal (O5), unduh Mailpit dari `github.com/axllent/mailpit/releases` lalu jalankan perintah `mailpit` (SMTP aktif di port `1025`, kotak masuk dapat dibuka di `http://localhost:8025`).
4. Jalankan berurutan
    ```
   php artisan migrate:fresh                       # membuat semua tabel
   php artisan db:seed --class=AkunSeeder          # akun uji Manajer, Kasir, Pelanggan
   php artisan impor:data-awal                     # impor data awal CSV
   php artisan db:seed --class=DemoSeeder          # data demo (stok Susu UHT = 300 ml)
   php artisan serve
   ```
5. Buka http://localhost:8000 di browser.

Cek hasil impor sebelum menyimpan: php artisan impor:data-awal --dry-run (tidak menyimpan apa pun, hanya menampilkan laporan).

## 4. Cara memasang APK

**Tidak sempat diimplementasikan.** Folder /apk belum berisi berkas APK karena aplikasi Android Pelanggan tidak sempat diimplementasikan.

## 5. Akun uji

| Peran | Login | Password | Keterangan |
|---|---|---|---|
| Manajer | username = manajer | manajer123 | Web |
| Kasir | username = kasir | kasir123 | Web |
| Pelanggan | nomor HP 081234567890 | pelanggan123 | Akun sudah ada di database dan dipakai untuk menguji reset password oleh Kasir, karena APK tidak sempat dikerjakan. |


## 6. Letak berkas

| Hal | Letak |
|---|---|
| Migrasi | `database/migrations/` |
| Impor data awal CSV | `app/Console/Commands/ImporDataAwal.php` (alat bantu: `app/Support/CsvImpor.php`; berkas CSV: `database/data/`) |
| Seeder data demo | `database/seeders/DemoSeeder.php` |
| Perintah menjalankan seeder data demo | `php artisan db:seed --class=DemoSeeder` |


## 7. Keputusan saya

Hal yang di PDF ditandai "Anda tentukan sendiri", dan keputusan lain yang saya ambil:

- **Login staf:** Kasir dan Manajer memakai username dan password. Pelanggan memakai nomor HP. Login dibatasi 4 percobaan per menit per IP.
- **Format nomor HP pelanggan:** hanya angka, 10 sampai 15 digit, dan unik (kolom nomorHp bersifat unik dan maksimal 15 karakter). Penolakan nomor yang salah format akan diterapkan pada pendaftaran lewat API, namun tidak sempat dikerjakan. Untuk uji, akun Pelanggan disiapkan lewat AkunSeeder dengan nomor 081234567890, dan dipakai untuk menguji reset password oleh Kasir.
- **Menu tidak dihapus**, hanya dinonaktifkan dan diaktifkan kembali, agar riwayat pesanan tetap utuh. Bahan juga tidak dapat dihapus.
- **Menu nonaktif atau tanpa resep** tidak ditampilkan di halaman Buat Pesanan dan ditolak server bila dikirim. Menu yang punya resep tetapi bahannya kurang dari satu porsi ditampilkan sebagai Habis.
- **Perubahan harga:** harga jual saat pesanan dibuat disimpan di `item_pesanan.hargaJualSaatPesan`, dan `subtotal`, `diskon`, `serviceCharge`, `pajak`, `total` disimpan di tabel `pesanan`. Struk dan laporan membaca angka tersimpan, sehingga tidak berubah bila harga menu diubah.
- **Pembatalan:** status menjadi `Dibatalkan` dan `dibatalkanPada` diisi. Stok dikembalikan dari tabel `pesanan_bahan` (catatan bahan yang dipotong pada pesanan itu). Pesanan batal tidak dihitung di laporan penjualan.
- **Pesanan aman dari balapan:** pembuatan pesanan dan pembatalan berjalan dalam transaksi database, dan baris bahan dikunci (`lockForUpdate`) saat stok diperiksa dan dipotong.
- **Reset password pelanggan oleh Kasir:** password sementara 8 karakter acak (huruf besar dan angka, tanpa karakter yang mirip seperti O dan 0), `mustChangePassword = true`, ditampilkan sekali di layar Kasir.
- **Impor data awal CSV** (`php artisan impor:data-awal`). Berkas CSV klien tidak diedit; pembersihan dilakukan di kode, dalam satu transaksi, dan aman dijalankan ulang (tidak menggandakan data):
  - **Satuan:** kg diubah ke g (×1000), liter ke ml (×1000); g, ml, dan pcs tetap. Stok awal dan harga per satuan ikut dikonversi ke satuan dasar (misalnya Rp180.000/kg menjadi Rp180/g). Angka desimal bertitik seperti "1.5" dibaca benar.
  - **Batas minimum awal:** 0 untuk semua bahan.
  - **Nama bahan di resep yang salah ketik:** dicocokkan persis dulu (huruf besar/kecil dan spasi diabaikan). Bila tidak persis, dipilih bahan dengan kemiripan tertinggi memakai `similar_text` dengan ambang minimal 80%. Contoh: "Biji kopi arabica" menjadi "Biji kopi arabika" (94%).
  - **Bahan yang tidak terdaftar:** bila kemiripan di bawah 80%, baris resep tidak diimpor dan dicatat di laporan impor ("Susu oat" 75% dan "Sirup vanila" 64%).
  - **Harga awal bahan:** diambil dari CSV, dengan tanggal pembaruan = waktu impor. Sinkron Supplier kemudian menimpanya.
  - **Kolom kategori di menu.csv:** dipakai untuk fitur O2 (happy hour).
  - **Seeder demo** terpisah dari impor dan dijalankan sesudahnya: mengatur stok Susu UHT menjadi 0,3 liter = 300 ml.
- **Integrasi Supplier:** hanya memperbarui harga bahan (sehingga HPP dan margin ikut berubah), **tidak mengubah harga jual menu**. Satuan dari Supplier dinormalkan ke satuan dasar. Bila layanan tidak dapat dihubungi, API key salah, atau data tidak dapat dipakai, sistem memakai harga terakhir dan menampilkan banner dengan tanggal pembaruan harga terakhir.
- **Zona waktu:** `Asia/Jakarta` (WIB), termasuk untuk penentuan jam happy hour.
- **O2 Happy hour:** pesanan yang dibuat pukul 14.00 sampai sebelum 16.00 WIB mendapat diskon 20% untuk item kategori Minuman (Makanan tidak didiskon). Jam dicek di server berdasarkan waktu pesanan dibuat. Service 5% dan pajak 10% dihitung dari subtotal setelah diskon. `hargaJualSaatPesan` tetap harga normal; nilai diskon disimpan di `pesanan.diskon`. Laporan penjualan per menu memakai harga normal (sebelum diskon), sedangkan total pesanan di struk sudah setelah diskon.


## 8. Lembar self-check

| No | Butir penerimaan | Klaim | Langkah uji singkat |
|---|---|---|---|
| 1 | Kelola bahan (satuan dasar, nama tidak ganda), menu (bisa dinonaktifkan), dan resep (multi bahan, takaran) | Ya | Login Manajer. **Bahan Baku:** tambah bahan baru; tambah lagi dengan nama sama tetapi huruf besar/kecil berbeda atau diberi spasi di awal: ditolak. **Menu & Resep:** ubah menu, matikan "Menu Aktif" lalu simpan, nyalakan lagi; tambah beberapa bahan ke resep dan ubah takarannya |
| 2 | Stok masuk, batas minimum per bahan, bahan menipis mengikuti | Ya | **Stok Masuk:** catat pembelian, stok di Bahan Baku bertambah. Ubah batas minimum satu bahan sampai ≥ stoknya: bahan itu langsung muncul di daftar bahan menipis di dashboard |
| 3 | Pesanan beberapa item, stok berkurang sesuai resep × porsi, menu tanpa resep atau nonaktif tidak dapat dipesan | Ya | Login Kasir, **Buat Pesanan**: pesan 2 item berbeda. Cek stok bahan di Bahan Baku (Manajer) berkurang sebesar takaran × porsi. Menu tanpa resep dan menu nonaktif tidak dapat dipilih |
| 4 | Pesanan ditolak bila bahan tidak cukup, kebutuhan gabungan antar item dihitung benar (butir inti) | Ya | Setelah DemoSeeder (Susu UHT 300 ml): pesan 1 Latte (susu 150 ml) + 1 Cokelat Panas (susu 180 ml). Masing-masing cukup, tetapi gabungannya 330 ml: ditolak dan Susu UHT tampil sebagai bahan yang kurang. Pesan 2 Latte (300 ml): berhasil; porsi berikutnya ditolak |
| 5 | Menu otomatis Habis bila bahan tidak cukup untuk 1 porsi | Ya | Habiskan Susu UHT (atau ubah stoknya lewat pesanan); menu berbahan susu otomatis berlabel Habis di Buat Pesanan dan tidak dapat dipilih |
| 6 | Status berjenjang, loncat ditolak; batal hanya saat Baru, hanya oleh Kasir, stok kembali | Ya | **Antrean Pesanan** (Kasir): Baru → Diproses → Selesai; tidak ada jalan melompat. Batalkan pesanan Baru: stok kembali. Tombol batal tidak tersedia setelah Diproses. Manajer membuka alamat antrean atau buat pesanan langsung: 403 |
| 7 | Struk: subtotal, service 5%, pajak 10% (urutan benar), total; struk lama tidak berubah bila harga menu diubah (butir inti) | Ya | Buat pesanan dengan subtotal Rp100.000 di luar jam happy hour: service Rp5.000, pajak Rp10.500, total Rp115.500. Ubah harga jual menu itu (Manajer), buka kembali struk lama: angkanya tidak berubah |
| 8 | HPP dan margin per menu dari resep | Ya | Dashboard Manajer: tabel margin per menu. Ubah takaran resep atau sinkron harga bahan, HPP dan margin ikut berubah; harga jual tidak |
| 9 | Laporan penjualan per menu, bahan menipis, margin per menu; hak akses; Kasir melihat menu tanpa resep, HPP, margin; Manajer tidak membuat pesanan | Ya | Dashboard Manajer: laporan penjualan per menu dengan pilihan periode, daftar bahan menipis, margin per menu. Login Kasir, buka alamat `/manajer/dashboard`, `/manajer/menu`, `/manajer/bahan`, `/manajer/stok-masuk` langsung: 403. Login Manajer, buka `/kasir/pesanan/buat` atau antrean langsung: 403. Halaman Buat Pesanan Kasir tidak menampilkan resep, HPP, atau margin (juga tidak di "view source") |
| 10 | Data awal CSV: satuan dinormalkan, nama salah ketik dicocokkan, bahan tidak dikenal tidak diimpor, batas minimum awal 0 | Ya | Setelah `impor:data-awal`: semua satuan bahan hanya g/ml/pcs, batas minimum semua 0, resep Flat White berisi "Biji kopi arabika", resep Latte tanpa Susu oat, resep Mocha tanpa Sirup vanila |
| 11 | Integrasi Supplier (dengan API key), fallback harga terakhir + tanggal | Ya | Dashboard Manajer, "Sinkronkan Harga Supplier": pesan hijau berisi jumlah harga diperbarui; harga dan tanggal di Bahan Baku berubah; harga jual menu tidak berubah. Ubah `SUPPLIER_API_KEY` di `.env` menjadi salah, jalankan `php artisan config:clear`, sinkron lagi: banner merah dengan tanggal pembaruan harga terakhir, sistem tetap berjalan |
| 12 | Akun pelanggan lengkap (APK) | **Tidak** | APK dan REST API tidak sempat diimplementasikan. Yang sudah ada: akun Pelanggan di database dan reset password oleh Kasir (**Reset Password Pelanggan**) yang mengisi password sementara dan `mustChangePassword` |
| 13 | Pelanggan (APK) memesan dengan memilih nomor meja; satu pesanan Baru | **Tidak** | Tidak sempat diimplementasikan. Aturan satu pesanan Baru per pelanggan sudah ada di `PesananService` tetapi belum dapat diuji tanpa APK |
| 14 | Pelanggan (APK) memantau status dan struk pesanannya sendiri | **Tidak** | Tidak sempat diimplementasikan |

Aturan lain yang dikerjakan di web: Kasir dan Manajer dapat login, logout, dan mengganti password sendiri (menu "Ganti Password" di sidebar).

**Fitur opsional yang dikerjakan:**
| No | Fitur | Dikerjakan |
|---|---|---|
| O1 | Ukuran Reguler dan Large | **Ya**. Khusus kategori `Minuman`: `Large` menambah harga +Rp5.000, takaran bahan `g` dan `ml` dikali 1,5, bahan `pcs` tetap. Uji: di Buat Pesanan pilih "Large" pada satu minuman, harga naik Rp5.000 dan stok bahan g/ml berkurang 1,5× takaran resep (gelas/tutup tetap 1×). Pesan Reguler dan Large dari menu yang sama: tampil sebagai dua baris. Ukuran tampil di struk dan antrean. |
| O2 | Promo happy hour | **Ya**. Uji: pada pukul 14.00 sampai sebelum 16.00 WIB, buat pesanan berisi Minuman di Buat Pesanan; baris "Diskon Happy Hour" muncul di pratinjau, struk, dan antrean. Contoh 2 Latte + 1 Kentang Goreng: subtotal Rp81.000, diskon Rp11.200, service Rp3.490, pajak Rp7.329, total Rp80.619. Di luar jam itu tanpa diskon, total Rp93.555 |
| O3 | Penyesuaian stok (rusak/opname) | **Ya**. Menu **Penyesuaian Stok** khusus Manajer (`/manajer/penyesuaian-stok`). Uji: catat bahan rusak (stok berkurang), lalu stok opname (stok diganti hasil hitung fisik). Alasan wajib: bila kosong ditolak; jumlah rusak melebihi stok juga ditolak. Semua tercatat di riwayat. |
| O4 | Laporan jam ramai | **Ya**. Dashboard Manajer, bagian "Laporan Jam Ramai", mengikuti filter tanggal yang sama. Uji: buat beberapa pesanan lalu cek jumlah per jam dan penanda "Paling ramai"; batalkan satu pesanan, jumlah jamnya berkurang. |
| O5 | Reset password lewat email | **Ya (sisi server)**. APK Pelanggan tidak dikerjakan, sehingga yang tersedia: Kasir mengisi/mengosongkan email pelanggan di Reset Password Pelanggan, serta `POST /api/lupa-password` dan `POST /api/reset-password`. Uji: isi email akun 081234567890, jalankan `mailpit`, kirim `POST /api/lupa-password` lewat Postman/curl dengan body `{"email":"..."}`, lihat kode 6 digit di `http://localhost:8025`, lalu `POST /api/reset-password` dengan `email`, `kode`, `password`, `password_confirmation`. Kode berlaku 15 menit dan sekali pakai; akun tanpa email tetap bisa login dan direset Kasir. |


## 9. Belum selesai / keterbatasan

- **APK Android dan REST API pemesanan untuk Pelanggan tidak sempat diimplementasikan**, sehingga butir 12, 13, dan 14 tidak saya klaim. Folder `/apk` belum berisi berkas APK karena aplikasi Android Pelanggan tidak sempat diimplementasikan.
- Untuk **O5**, karena APK tidak dikerjakan, alur reset password lewat email hanya tersedia di sisi server (input email oleh Kasir + endpoint API + Mailpit) dan diuji melalui Postman/curl.
- Laporan penjualan per menu memakai harga normal (sebelum diskon happy hour).


## 10. Referensi dan bantuan

- **Claude (AI):** membantu menyusun perancangan, kerangka controller, service pesanan dan stok, perintah impor CSV beserta pencocokan nama bahan, integrasi Supplier, fitur happy hour. Saya menjalankan dan menguji hasilnya sendiri. Bug yang saya temukan saat pengujian (sinkron Supplier yang melaporkan berhasil padahal harga tidak tersimpan, nomor HP dan tanggal daftar kosong di halaman reset password pelanggan, perintah impor yang tidak terdaftar) dilaporkan kembali dan diperbaiki.
- **Gemini (AI):** membantu menyusun rancangan UI, menjelaskan beberapa syntax code yang asing bagi saya, membantu menjelaskan flow dan struktur yang sesuai pada studi kasus projek kafe ini.
- **Dokumentasi Laravel** (laravel.com/docs) membantu pemahaman untuk basic syntax, route, dan controller.
- **Flowbite dan Tailwind CSS** (flowbite.com, tailwindcss.com) untuk komponen tampilan.
- **Dokumen soal UKK** (Lampiran A dan B) sebagai acuan aturan bisnis, butir penerimaan, dan struktur README.

















