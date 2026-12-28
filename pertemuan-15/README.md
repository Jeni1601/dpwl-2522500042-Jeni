# pertemuan-15
# P15 - Laporan Lanjutan, Pencetakan, dan Penguatan Arsitektur MVC

## A. Validasi Baseline P14

| Komponen | Hasil Pemeriksaan | Status |
|---|---|---|
| Sumber artefak P14 | Artefak P14 digunakan sebagai dasar pengembangan P15. | Sesuai |
| Workspace dan konfigurasi | Workspace `dpwl-nim` tersedia dan konfigurasi aplikasi disesuaikan dengan lingkungan lokal. | Sesuai |
| Struktur aplikasi dan MVC | Struktur Model, View, Controller, konfigurasi, dan route tersedia. | Sesuai |
| Koneksi basis data | Koneksi aplikasi ke basis data MySQL berjalan dengan baik. | Sesuai |
| Route Laporan Sewa | Route `admin/laporan/sewa` tersedia dan dapat diakses. | Sesuai |
| Controller Laporan Sewa | Method `sewa()` pada `Laporan_controller.php` tersedia. | Sesuai |
| Model pengolahan laporan | Method `getLaporanTransaksi()` pada `Dasbor_model.php` tersedia untuk mengolah data laporan. | Sesuai |
| View Laporan Sewa | File `laporan_sewa.php` tersedia dan dapat menampilkan laporan. | Sesuai |
| Fitur P1–P14 | Fitur yang telah dikembangkan pada P1–P14 tetap tersedia dan berjalan. | Sesuai |
| Pengujian kondisi awal | Halaman dasbor dan Laporan Sewa dapat dibuka serta filter periode dapat digunakan. | Sesuai |

**Temuan dan perbaikan:**

- Tidak ditemukan kendala yang menghambat pengembangan P15.
- Baseline P14 digunakan sebagai dasar pengembangan fitur laporan lanjutan dan pencetakan.

**Status Baseline P14:** Siap Digunakan

**Catatan:**

- Pengembangan P15 dilakukan dengan melanjutkan aplikasi DPWL dari P14.
- Struktur MVC dan fitur sebelumnya tetap dipertahankan.
- Pengembangan selanjutnya difokuskan pada laporan lanjutan dan keluaran cetak.

## B. Analisis Kebutuhan Laporan Lanjutan dan Pencetakan 
 
### B.1. Kebutuhan Laporan Lanjutan 
 
Pengembangan P15 melanjutkan fitur Laporan Sewa P14 dengan 
mempertahankan penyaringan berdasarkan periode. 
 
Informasi yang disajikan meliputi: 
 
1. Periode laporan. 
2. Rincian transaksi penyewaan. 
3. Jumlah transaksi. 
4. Total pembayaran sewa. 
5. Total denda. 
 
### B.2. Kebutuhan Keluaran Cetak 
 
Keluaran cetak dikembangkan dengan ketentuan: 
 
1. Menggunakan parameter periode yang sama dengan laporan pada layar. 
2. Menampilkan rincian dan rekapitulasi laporan. 
3. Menggunakan CSS @media print. 
4. Menggunakan JavaScript window.print(). 
5. Menyembunyikan elemen antarmuka yang tidak diperlukan. 
6. Mempertahankan pengendalian akses admin. 
 
### B.3. Pemetaan Kebutuhan ke Komponen MVC 
 
| Komponen   | Tanggung Jawab                                        | 
| ---------- | ----------------------------------------------------- |
| Model      | Mengambil dan mengolah data Laporan Sewa.             | 
| Controller | Mengelola akses, parameter, data, dan alur penyajian. | 
| View       | Menampilkan laporan dan keluaran siap cetak.          | 
 
### B.4. Komponen yang Digunakan 
 
| Komponen   | File/Method                                | Rencana Penggunaan                             
| 
| ---------- | ------------------------------------------ | ---------------------------------------------- | 
| Model      | Dasbor_model::getLaporanTransaksi()        | Digunakan kembali.                             
| 
| Controller | Laporan_controller::sewa()                 | Dipertahankan dan disesuaikan jika 
diperlukan. | 
| Controller | Laporan_controller::cetakSewa()            | Menangani keluaran cetak.                      
| 
| Controller | Laporan_controller::ambilDataLaporanSewa() | Menyiapkan data laporan dan 
rekapitulasi.      | 
| View       | admin/laporan_sewa.php                     | Menampilkan laporan dan tombol cetak.          
| 
| View       | admin/laporan_sewa_cetak.php               | Menampilkan keluaran siap cetak.               
| 
| Route      | admin/laporan/sewa/cetak                   | Mengakses method keluaran cetak.               
| 
 
### B.5. Ketentuan Pengembangan 
 - Menggunakan kembali Model laporan P14. - Mempertahankan fitur P1–P14 yang masih digunakan. - Menggunakan parameter dan kriteria laporan yang konsisten. - Mempertahankan pengendalian akses admin. - Tidak menambahkan fitur laporan lain di luar ruang lingkup P15. - Tidak mengubah struktur basis data tanpa kebutuhan yang terbukti. 
 
**Catatan:** Implementasi dan hasil pengujian akan dicatat pada 
bagian berikutnya sesuai tahapan pengembangan P15.

## C. Pengolahan Data Laporan untuk Keluaran Cetak 
### C.1. Model yang Digunakan 
Model pengolahan laporan menggunakan berkas: 
`application/models/Dasbor_model.php` 
Method yang digunakan: 
`getLaporanTransaksi($tanggalMulai, $tanggalSelesai)` 
Method tersebut digunakan kembali untuk memperoleh data laporan Sewa berdasarkan periode transaksi. 
### C.2. Teknik Pengolahan Data 
Pengolahan data laporan menerapkan: 
1. MySQLi untuk koneksi dan interaksi dengan basis data. 
2. Prepared statement untuk pemrosesan parameter periode. 
3. INNER JOIN untuk menghubungkan transaksi dengan data penyewa. 
4. Subquery untuk menghitung jumlah kendaraan, pembayaran valid, dan denda. 
5. COUNT() dan SUM() untuk penghitungan data. 
6. Filtering berdasarkan tanggal mulai transaksi. 
## C. Pengolahan Data Laporan untuk Keluaran Cetak

### C.1. Model yang Digunakan

Model pengolahan laporan menggunakan berkas:

`application/models/Dasbor_model.php`

Method yang digunakan:

`getLaporanTransaksi($tanggalMulai, $tanggalSelesai)`

### C.2. Teknik Pengolahan Data

Pengolahan data laporan menerapkan:

1. MySQLi untuk koneksi basis data.
2. Prepared statement untuk parameter periode.
3. INNER JOIN untuk menghubungkan data transaksi dan penyewa.
4. Subquery untuk menghitung jumlah kendaraan, pembayaran valid, dan denda.
5. COUNT() dan SUM() untuk penghitungan data.
6. Filtering berdasarkan tanggal mulai transaksi.

### C.3. Hasil Pemeriksaan

- Periode yang diperiksa: 01 Desember 2026 sampai 27 Desember 2026.
- Kondisi data: Data tersedia.
- Kesesuaian data transaksi: Data transaksi ditampilkan sesuai periode yang dipilih.
- Kesesuaian jumlah kendaraan: Jumlah kendaraan sesuai dengan data transaksi.
- Kesesuaian pembayaran dan denda: Nilai pembayaran valid dan denda ditampilkan sesuai hasil pengolahan data.
- Temuan atau perbaikan: Tidak ditemukan kendala pada proses pengolahan data laporan.

### C.4. Kesimpulan

Model laporan Sewa dapat digunakan kembali untuk menyediakan data pada halaman laporan dan keluaran cetak. Pengolahan data menggunakan parameter periode yang sama sehingga informasi laporan dapat ditampilkan secara konsisten.

## D. Pengembangan Controller Laporan dan Keluaran Cetak

### D.1. Berkas dan Method

Berkas yang dikembangkan:

`application/controllers/Laporan_controller.php`

Method yang digunakan:
- `sewa()` untuk menampilkan halaman laporan.
- `cetakSewa()` untuk menampilkan keluaran siap cetak.
- `ambilDataLaporanSewa()` untuk menyiapkan filter, data, dan rekapitulasi.
- `validasiTanggal()` untuk memvalidasi parameter tanggal.
- `wajibMetode()` untuk membatasi metode HTTP.

### D.2. Pengendalian Permintaan

Controller menerapkan:
- Pemeriksaan hak akses admin.
- Pembatasan metode HTTP GET.
- Validasi format dan validitas tanggal.
- Pemeriksaan urutan tanggal mulai dan tanggal selesai.
- Penanganan kesalahan pengambilan data laporan.

### D.3. Pengolahan dan Penyajian Data

Data laporan diperoleh melalui:

`Dasbor_model::getLaporanTransaksi()`

Rekapitulasi yang disiapkan Controller meliputi:
- Total pembayaran sewa.
- Total denda.

Data yang sama digunakan untuk halaman laporan dan keluaran cetak.

### D.4. Hasil Pengujian

- Halaman Laporan Sewa: Berhasil.
- Filter periode: Berhasil.
- Validasi tanggal: Berhasil.
- Periode tanpa transaksi: Berhasil.
- Pengendalian akses halaman laporan: Berhasil.
- Kesesuaian data dan rekapitulasi: Berhasil.

Pengujian route dan keluaran cetak dilanjutkan pada Bagian E dan F.

**Temuan atau perbaikan:**

- Tidak ditemukan kendala yang menghambat pengembangan Controller.
- Controller dapat mengolah data laporan sesuai periode yang dipilih.

### D.5. Kesimpulan

Controller telah berhasil mengelola permintaan laporan dan keluaran cetak dengan menggunakan sumber data serta parameter periode yang sama. Controller siap diintegrasikan dengan route dan View keluaran cetak pada tahap berikutnya.
### E.3. Pemeriksaan Route dan Navigasi

Pemeriksaan dilakukan untuk memastikan route laporan telah diarahkan ke Controller yang sesuai dan navigasi P15 telah terintegrasi dengan struktur menu aplikasi.

Aspek pemeriksaan meliputi:

1. Route `admin/laporan/sewa` diarahkan ke `Laporan_controller/sewa`.
2. Pemanggilan URL laporan mencapai proses pada method `sewa()`.
3. Menu Laporan memiliki tautan menuju route `admin/laporan/sewa`.
4. Menu Dasbor Analitik memiliki tautan menuju route dashboard.
5. Route dan menu administrasi P1–P14 tetap dipertahankan.
6. Pengendalian akses admin tetap mengikuti mekanisme autentikasi aplikasi.

Pada tahap ini, pesan View tidak ditemukan dapat diterima apabila menunjukkan bahwa Controller telah mencapai proses pemanggilan View laporan. Kondisi tersebut belum menunjukkan bahwa halaman laporan berhasil ditampilkan. Pengujian tampilan dilanjutkan setelah View dibuat pada tahap F.

**Hasil Pemeriksaan Aktual:**

| No. | Aspek Pemeriksaan | Hasil Aktual | Status |
|---|---|---|---|
| 1 | Pemetaan route laporan | Route `admin/laporan/sewa` diarahkan ke `Laporan_controller/sewa`. | Sesuai |
| 2 | Pemanggilan method `sewa()` | URL laporan mencapai proses method `sewa()` pada Controller. | Sesuai |
| 3 | Tautan menu Laporan | Menu Laporan mengarah ke route `admin/laporan/sewa`. | Sesuai |
| 4 | Tautan menu Dasbor Analitik | Menu Dasbor Analitik mengarah ke halaman dashboard. | Sesuai |
| 5 | Keberlanjutan route dan menu P1–P14 | Route dan menu administrasi sebelumnya tetap dipertahankan. | Sesuai |
| 6 | Pengendalian akses admin | Akses laporan mengikuti mekanisme autentikasi admin. | Sesuai |

**Catatan Temuan dan Perbaikan:**

- Route laporan telah diarahkan ke Controller dan method yang sesuai.
- Pemanggilan URL laporan telah mencapai proses method `sewa()`.
- Menu Laporan dan Dasbor Analitik tetap terhubung dengan route masing-masing.
- Route dan menu administrasi dari P1–P14 tetap dipertahankan.
- Pengujian tampilan laporan dilanjutkan pada tahap F setelah View selesai dikembangkan.

**Status Pemeriksaan E.3:** Sesuai
## F. Pengembangan View Laporan dan Keluaran Cetak 
 
### F.1. Perubahan View Laporan 
 
Berkas yang diperbarui: 
 
`application/views/admin/laporan_sewa.php` 
 
Perubahan: 
 - Menambahkan tombol Cetak Laporan. - Meneruskan parameter tanggal mulai dan tanggal selesai ke route cetak. - Membuka keluaran cetak pada tab baru. 
 
### F.2. View Keluaran Cetak 
 
Berkas baru: 
 
`application/views/admin/laporan_sewa_cetak.php` 
 
Informasi yang disajikan: 
 - Judul dan periode laporan. - Total pembayaran sewa valid. - Total denda. - Jumlah transaksi. - Rincian transaksi penyewaan. 
 
Teknik pencetakan: 
 - CSS @page untuk ukuran dan orientasi kertas. - CSS @media print untuk mengatur elemen yang dicetak. - window.print() untuk membuka fasilitas pencetakan browser. 
 
### F.3. Hasil Pengujian

Berdasarkan pengujian yang dilakukan pada view laporan sewa dan keluaran cetak, diperoleh hasil sebagai berikut:

| No. | Komponen Pengujian | Hasil |
|---|---|---|
| 1 | Tombol Cetak Laporan | Berhasil |
| 2 | Penerusan parameter periode | Berhasil |
| 3 | Kesesuaian rekapitulasi | Berhasil |
| 4 | Kesesuaian rincian transaksi | Berhasil |
| 5 | Penanganan data kosong | Berhasil |
| 6 | Tampilan pratinjau cetak | Berhasil |
| 7 | Penyimpanan PDF | Berhasil |
| 8 | Pengendalian akses route cetak | Berhasil |

**Temuan atau perbaikan:**

Pada pengujian ditemukan tampilan tombol Cetak Laporan yang muncul dua kali dan tata letak filter periode yang kurang rapi. Perbaikan dilakukan pada berkas `application/views/admin/laporan_sewa.php` dengan menghapus tombol cetak yang duplikat dan merapikan susunan elemen filter. Setelah perbaikan, tampilan laporan menjadi lebih terstruktur dan mudah digunakan.

### F.4. Kesimpulan

View laporan dan keluaran cetak telah berhasil menyajikan data berdasarkan periode yang dipilih dengan rekapitulasi dan rincian transaksi yang konsisten. Fitur pencetakan laporan dapat digunakan untuk menampilkan pratinjau dan menyimpan laporan dalam bentuk PDF.