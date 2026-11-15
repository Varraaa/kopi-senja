## 1. Ringkasan

**Kedai Kopi Senja** adalah sistem untuk kafe satu outlet yang dimiliki oleh Kak Rani. Sebelumnya pesanan ditulis di kertas, stok baru dihitung setelah kedai tutup, dan harga bahan yang berubah-ubah membuat laba per menu tidak jelas.

Sistem ini dipakai untuk 3 peran:

| Peran | Platform | Tugas |
|---|---|---|
| **Kasir** | Web | Membuat pesanan, mengubah status, membatalkan pesanan (hanya saat Baru), melihat daftar menu (tanpa resep, HPP, margin), mereset password pelanggan |
| **Manajer** | Web | Mengelola menu (termasuk menonaktifkan), resep, bahan, batas minimum, stok masuk, serta melihat laporan, HPP, dan margin |
| **Pelanggan** | APK Android | Mendaftar sendiri, memesan dengan memilih nomor meja, memantau status dan struk pesanannya sendiri |

Alur kerja yang dibangun:
1. Manajer mengatur bahan, menu, dan resep (takaran per bahan).
2. Saat pesanan dibuat (oleh Kasir atau Pelanggan), stok bahan terpotong otomatis sebesar takaran resep × jumlah porsi. Bila stok tidak cukup, pesanan ditolak dan bahan yang kurang akan ditampilkan.
3. Pesanan berjalan Baru - Diproses - Selesai. Pembatalan hanya oleh Kasir saat status Baru, dan stok dikembalikan.
4. Struk menampilkan subtotal, service 5%, pajak 10%, dan total. Angka struk disimpan saat pesanan dibuat sehingga tidak berubah walau harga menu diubah.
5. Harga bahan diambil dari layanan Supplier untuk menghitung HPP dan margin. Bila layanan mati, sistem memakai harga terakhir beserta tanggal pembaruannya.



## 2. Teknologi

