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