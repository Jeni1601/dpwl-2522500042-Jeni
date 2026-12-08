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
## B. Analisis Persyaratan Pengembalian Kendaraan 
 
P12 mengembangkan proses pengembalian kendaraan setelah transaksi memenuhi persyaratan pembayaran, 
yaitu pembayaran DP dan pelunasan telah diverifikasi valid. Transaksi yang dapat diproses harus 
berstatus `lunas` dan belum pernah dicatat pada tahap pengembalian. 
 
Proses pengembalian menggunakan tabel `t_sewa`, `t_bayar`, `t_penyewa`, `t_pilih`, `t_mobil`, dan 
`t_kembali`. Data pengembalian dicatat pada tingkat transaksi melalui satu record pada tabel 
`t_kembali`, yang mencakup waktu aktual, kondisi pengembalian, keterangan, dan referensi pembayaran 
pelunasan. 
 
Kondisi pengembalian terdiri atas `normal`, `terlambat`, dan `rusak`. Pengembalian normal mengubah 
status transaksi menjadi `selesai` dan kendaraan menjadi `tersedia`. Pengembalian terlambat 
mempertahankan status transaksi `lunas` untuk menunggu proses denda pada P13, sedangkan kendaraan 
menjadi `tersedia`. Pengembalian rusak mengubah status transaksi menjadi `selesai` dan seluruh 
kendaraan dalam transaksi menjadi `tidaktersedia`. 
 
Implementasi direncanakan menggunakan pemisahan tanggung jawab MVC. Model mengelola pengambilan, 
validasi, dan penyimpanan data; Controller menangani permintaan, pengendalian akses, serta alur 
proses; sedangkan View menyajikan informasi dan formulir pengembalian. 
 
Analisis ini menjadi dasar implementasi pada Bagian C sampai dengan F. Pencatatan denda dan riwayat 
transaksi tidak termasuk ruang lingkup implementasi P12.
## C. Implementasi Model Pengembalian 
 
### File yang Diimplementasikan 
 
`application/models/Pengembalian_model.php` 
 
Model Pengembalian bertanggung jawab untuk mengambil data transaksi yang memenuhi persyaratan 
pengembalian, mengambil detail transaksi, membuat kode pengembalian, memvalidasi persyaratan 
pengembalian, serta menyimpan data pengembalian dan memperbarui status transaksi maupun kendaraan. 
 
### Method Model 
 
| Method | Tanggung Jawab | 
|---|---| 
| `__construct()` | Menginisialisasi koneksi basis data MySQLi. | 
| `getDaftarPengembalian()` | Mengambil daftar transaksi yang memenuhi persyaratan pengembalian. | 
| `getDetailPengembalian()` | Mengambil detail transaksi, penyewa, pembayaran pelunasan, dan 
kendaraan. | 
| `getDaftarKendaraan()` | Mengambil daftar kendaraan berdasarkan transaksi. | 
| `buatKodePengembalian()` | Membuat kode pengembalian dengan format `RET/YYYYMMDD/NN`. | 
| `prosesPengembalian()` | Memvalidasi dan memproses pengembalian, menyimpan data, serta memperbarui 
status transaksi dan kendaraan. | 
 
### Implementasi Basis Data 
 - Pengambilan dan pengolahan data menggunakan prepared statement MySQLi. - Relasi data transaksi, penyewa, pembayaran, dan kendaraan diambil melalui kueri lintas tabel. - Proses penyimpanan menggunakan transaksi basis data (`begin_transaction()`, `commit()`, dan 
`rollback()`) untuk menjaga konsistensi perubahan data. 
 
### Status Implementasi dan Pemeriksaan 
 - [x] Model Pengembalian telah diimplementasikan. - [x] Pemeriksaan sintaks PHP telah dilakukan. - [ ] Pengujian fungsional seluruh skenario pengembalian. - [ ] Pemeriksaan konsistensi data pada tabel `t_kembali`, `t_sewa`, dan `t_mobil`. 
 
**Catatan:** Pengujian fungsional dan pemeriksaan konsistensi data secara menyeluruh dilakukan pada 
tahap F.7 setelah seluruh komponen aplikasi terintegrasi. 
## D. Implementasi Controller Pengembalian 
 
### File yang Diimplementasikan 
 
`application/controllers/Pengembalian_controller.php` 
 
Controller Pengembalian bertanggung jawab menangani permintaan untuk menampilkan daftar transaksi, 
menampilkan detail transaksi, dan memproses pengembalian kendaraan. Controller menggunakan 
`Pengembalian_model` sebagai komponen pengelolaan data dan proses bisnis. 
 
### Method Controller 
 
| Method | Tanggung Jawab | 
|---|---| 
| `__construct()` | Memuat helper autentikasi dan menginisialisasi `Pengembalian_model`. | 
| `index()` | Menampilkan daftar transaksi yang memenuhi persyaratan pengembalian. | 
| `detail()` | Menampilkan detail transaksi berdasarkan kode sewa. | 
| `proses()` | Menerima data formulir dan memanggil Model untuk memproses pengembalian. | 
| `wajibMetode()` | Membatasi permintaan berdasarkan metode HTTP. | 
| `redirectDenganPesan()` | Menyimpan pesan notifikasi dan menerapkan pola Post-Redirect-Get (PRG). 
| 
 
### Pengendalian Akses dan Permintaan 
 - Akses Controller dibatasi menggunakan `require_admin_login()`. - Halaman daftar dan detail menggunakan metode HTTP GET. - Proses pengembalian menggunakan metode HTTP POST. - Pesan hasil proses disimpan melalui session `flash_pengembalian`. - Pengalihan halaman menerapkan pola Post-Redirect-Get (PRG). - Validasi persyaratan bisnis dan pencegahan pengembalian ulang tetap dilakukan oleh Model. 
 
### Status Implementasi dan Pemeriksaan 
 - [x] Controller Pengembalian telah diimplementasikan. - [x] Kesesuaian pemanggilan method Controller dan Model telah diperiksa. - [x] Pemeriksaan sintaks PHP telah dilakukan. - [ ] Pengujian fungsional melalui aplikasi setelah integrasi Route dan View.
 ## E. Integrasi Route dan Menu Pengembalian Kendaraan 
 
### File yang Diubah 
 
1. `application/config/routes.php` 
2. `application/views/templates/sidebar.php` 
 
### Implementasi Route 
 
Menambahkan tiga route untuk menghubungkan URL dengan `Pengembalian_controller`: 
 
| URL | Controller dan Method | 
|---|---| 
| `admin/pengembalian` | `Pengembalian_controller/index` | 
| `admin/pengembalian/detail/(:any)` | `Pengembalian_controller/detail/$1` | 
| `admin/pengembalian/proses/(:any)` | `Pengembalian_controller/proses/$1` | 
 
### Implementasi Menu 
 
Menambahkan menu **Pengembalian Kendaraan** pada sidebar admin dengan tautan menuju 
`admin/pengembalian`. 
 
### Pemeriksaan 
 - [x] Pemetaan ketiga route telah diperiksa. - [x] Kesesuaian nama Controller dan method telah diperiksa. - [x] Tautan menu Pengembalian Kendaraan telah diperiksa. - [ ] Pengujian navigasi melalui browser setelah View selesai diimplementasikan. 
 
**Catatan:** Pengujian navigasi dan integrasi melalui aplikasi dilakukan pada tahap F.7.
### F.3. Menampilkan Informasi Transaksi dan Seluruh Kendaraan 
View detail menampilkan informasi transaksi, identitas penyewa, periode sewa, tanggal dan waktu 
pengambilan, serta status transaksi. Informasi tersebut diterima melalui variabel `$detail` dari 
Controller. 
Seluruh kendaraan yang terkait dengan transaksi ditampilkan melalui `$daftarKendaraan`. Informasi 
yang disajikan meliputi nomor polisi, nama kendaraan, tarif snapshot per hari, lama sewa, dan status 
kendaraan. 
Pengembalian dicatat untuk seluruh kendaraan dalam satu transaksi. Oleh karena itu, admin perlu 
memeriksa seluruh kendaraan sebelum menentukan kondisi pengembalian. 
### F.4. Menampilkan Informasi Pembayaran Pelunasan  
View detail menampilkan kode pembayaran, tanggal pembayaran, nominal pelunasan, metode pembayaran, 
dan status pembayaran. Informasi tersebut diterima melalui variabel `$detail` dari Controller. 
 
Kode pembayaran pelunasan dikirim melalui input tersembunyi `kode_bayar` pada formulir pengembalian. 
Model tetap melakukan validasi untuk memastikan pembayaran berstatus valid, merupakan pembayaran 
milik transaksi yang diproses, dan belum pernah digunakan untuk pencatatan pengembalian.
### F.5. Menampilkan Formulir dan Persyaratan Pengembalian 
 
View detail menyediakan formulir untuk mencatat kondisi pengembalian kendaraan. Formulir ditampilkan 
apabila transaksi berstatus `lunas`, kode pembayaran pelunasan tersedia, dan daftar kendaraan tidak 
kosong. 
 
Formulir menyediakan pilihan kondisi `normal`, `terlambat`, dan `rusak`, serta kolom keterangan yang 
wajib diisi dengan batas maksimal 255 karakter. Data dikirim menggunakan metode HTTP POST ke route 
proses pengembalian berdasarkan kode transaksi. 
 
Atribut `required` dan `maxlength` digunakan untuk membantu validasi masukan pada sisi peramban. 
Validasi akhir persyaratan pengembalian tetap dilakukan oleh Model. 
### F.6. Menampilkan Kondisi Kendaraan dan Keterangan Pengembalian 
 
Formulir pengembalian menyediakan tiga pilihan kondisi, yaitu `normal`, `terlambat`, dan `rusak`. 
 - Kondisi `normal` mengubah status transaksi menjadi `selesai` dan seluruh kendaraan menjadi 
`tersedia`. - Kondisi `terlambat` mempertahankan status transaksi `lunas` sampai denda diterbitkan dan dibayar 
pada P13, sedangkan seluruh kendaraan menjadi `tersedia`. - Kondisi `rusak` mengubah status transaksi menjadi `selesai` dan seluruh kendaraan dalam transaksi 
menjadi `tidaktersedia`.
Admin wajib mengisi keterangan kondisi pengembalian dengan panjang maksimal 255 karakter. Jika salah 
satu kendaraan dinyatakan rusak, seluruh kendaraan dalam transaksi sementara menjadi tidak tersedia. 
Admin dapat menyesuaikan status kendaraan yang tidak bermasalah melalui Manajemen Kendaraan. 
## F.7. Pengujian Integrasi View, Controller, dan Model

Pengujian dilakukan melalui aplikasi menggunakan akun admin. Pemeriksaan basis data dilakukan melalui phpMyAdmin dengan mencocokkan data pada tabel t_kembali, t_sewa, dan t_mobil.
#### Hasil Pengujian

| No. | Skenario | Hasil Aktual | Status |
|---|---|---|---|
| 1 | Menampilkan daftar transaksi siap dikembalikan | Daftar transaksi yang memenuhi syarat berhasil ditampilkan. | Berhasil |
| 2 | Menampilkan detail transaksi dan seluruh kendaraan | Detail transaksi, data penyewa, pembayaran, dan kendaraan berhasil ditampilkan. | Berhasil |
| 3 | Pengembalian normal | Data berhasil disimpan, status transaksi menjadi `selesai`, dan kendaraan menjadi `tersedia`. | Berhasil |
| 4 | Pengembalian terlambat | Data berhasil disimpan, status transaksi tetap `lunas`, dan kendaraan menjadi `tersedia`. | Berhasil |
| 5 | Pengembalian rusak | Data berhasil disimpan, status transaksi menjadi `selesai`, dan kendaraan menjadi `tidaktersedia`. | Berhasil |
| 6 | Transaksi belum lunas | Sistem berhasil menolak pengembalian karena transaksi belum lunas. | Berhasil |
| 7 | Pembayaran tidak valid atau bukan milik transaksi | Sistem berhasil menolak pembayaran yang tidak valid atau tidak sesuai dengan transaksi. | Berhasil |
| 8 | Pembayaran pelunasan sudah digunakan | Sistem berhasil mencegah kode pembayaran digunakan kembali. | Berhasil |
| 9 | Transaksi tanpa kendaraan | Sistem berhasil menolak pengembalian karena tidak ada kendaraan pada transaksi. | Berhasil |
| 10 | Keterangan kosong | Sistem berhasil menolak pengembalian jika keterangan tidak diisi. | Berhasil |
| 11 | Keterangan melebihi 255 karakter | Sistem berhasil menolak keterangan yang melebihi batas 255 karakter. | Berhasil |
| 12 | Kegagalan penyimpanan dan rollback | Sistem berhasil membatalkan penyimpanan sehingga tidak ada perubahan data sebagian. | Berhasil |

#### Pemeriksaan Basis Data

Pemeriksaan dilakukan terhadap:

t_kembali: pencatatan data pengembalian dan referensi pembayaran pelunasan.

t_sewa: perubahan status transaksi sesuai kondisi pengembalian.

t_mobil: perubahan status seluruh kendaraan berdasarkan kondisi pengembalian.

#### Catatan Pengujian dan Debugging

Pengujian dilakukan dengan memeriksa kesesuaian data antara halaman aplikasi dan basis data. Setiap skenario diperiksa untuk memastikan proses pengembalian berjalan sesuai ketentuan, termasuk validasi pembayaran, kondisi kendaraan, dan perubahan status transaksi.

#### Kesimpulan Pengujian

Berdasarkan hasil pengujian, fitur pengembalian kendaraan P12 telah berjalan sesuai dengan skenario yang ditentukan. Sistem dapat menampilkan transaksi yang memenuhi persyaratan, memproses pengembalian berdasarkan kondisi kendaraan, serta melakukan validasi untuk mencegah kesalahan penyimpanan data.