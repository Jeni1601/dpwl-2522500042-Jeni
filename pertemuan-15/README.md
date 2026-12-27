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