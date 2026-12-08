# pertemuan-12
# P12 - Penyelesaian atau Pengembalian Objek Transaksi dengan MVC 
## A. Dokumentasi Persiapan Baseline P11 
### A.1. Workspace dan Artefak P11 
Artefak P11 telah disalin ke workspace `dpwl-nim\` sebagai dasar pengembangan P12. Pengembangan 
dilakukan secara kumulatif dengan mempertahankan struktur aplikasi dan fitur dari pertemuan 
sebelumnya. 
### A.2. Struktur Aplikasi dan Basis Data 
Struktur aplikasi homemade MVC dan konfigurasi basis data MySQL telah diperiksa. Tabel yang 
digunakan dalam proses pengembalian meliputi `t_sewa`, `t_pilih`, `t_mobil`, `t_bayar`, `t_penyewa`, 
dan `t_kembali`. 
Pemeriksaan konfigurasi dan koneksi basis data dilakukan sebelum implementasi P12 dimulai.
### A.3. Pemeriksaan Fitur Serah Terima P11

Fitur serah terima kendaraan P11 telah diperiksa melalui aplikasi. Pengujian meliputi daftar transaksi, detail transaksi, informasi penyewa dan kendaraan, proses konfirmasi, pencatatan waktu aktual pengambilan, perubahan status transaksi dan kendaraan, serta pencegahan proses serah terima ulang.

Hasil pemeriksaan:
- Status pengujian: Berhasil.
- Temuan: Tidak ditemukan kendala.
- Perbaikan: Tidak diperlukan.
### A.4. Pemeriksaan Fitur Pembayaran dan Pelunasan

Fitur pembayaran DP, verifikasi pembayaran, dan pelunasan telah diperiksa melalui aplikasi. Pemeriksaan mencakup riwayat pembayaran, nominal pelunasan, status verifikasi, keterkaitan pembayaran dengan kode transaksi, perubahan status transaksi, serta tampilan informasi pembayaran dan dokumen transaksi.

Hasil pemeriksaan:
- Status pengujian: Berhasil.
- Temuan: Tidak ditemukan kendala.
- Perbaikan: Tidak diperlukan.
### A.5. Dokumentasi dan Repositori Git 
Dokumentasi P12 disiapkan pada `pertemuan-12\README.md`. Workspace `dpwl-nim\` digunakan untuk 
pengembangan aplikasi secara kumulatif, sedangkan hasil pekerjaan disimpan pada direktori 
`pertemuan-12\`. 
Pengelolaan versi dilakukan secara bertahap menggunakan Git dengan perintah `git add .`, `git commit -m`, dan `git push`. 