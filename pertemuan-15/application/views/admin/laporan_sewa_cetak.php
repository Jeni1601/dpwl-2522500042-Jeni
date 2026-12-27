<?php
require APPPATH . 'views/templates/header.php';
require APPPATH . 'views/templates/sidebar.php';

$filter = $filter ?? ['tanggal_mulai' => '', 'tanggal_selesai' => ''];
$errors = $errors ?? [];
$laporan = $laporan ?? [];
$e = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$rupiah = static fn($value): string => 'Rp ' . number_format((float) $value, 0, ',', '.');
$tanggal = static fn($value): string => date('d-m-Y', strtotime((string) $value));
?>

<style>
  .laporan-cetak { color: #222; }
  .laporan-cetak h2, .laporan-cetak .sub { text-align: center; }
  .ringkasan { display: flex; gap: 12px; margin-bottom: 12px; }
  .ringkasan div { flex: 1; border: 1px solid #999; padding: 8px 12px; }
  .ringkasan strong { display: block; font-size: 16px; }

  @page { size: A4 landscape; margin: 10mm; }

  @media print {
    .main-header, .main-sidebar, .main-footer, .control-sidebar,
    .control-sidebar-bg, .no-print { display: none !important; }
    .wrapper, .content-wrapper {
      margin: 0 !important; min-height: 0 !important; background: #fff !important;
    }
    .content, .box, .box-body {
      margin: 0 !important; padding: 0 !important; border: 0 !important; box-shadow: none !important;
    }
    html, body { height: auto !important; min-height: 0 !important; background: #fff !important; }
    .laporan-cetak, .laporan-cetak .table { font-size: 10px; }
    .laporan-cetak tr { page-break-inside: avoid; }
  }
</style>

<div class="content-wrapper">
  <section class="content">
    <div class="box box-default">
      <div class="box-body">

        <?php if ($errors): ?>
          <div class="alert alert-danger">
            <?php foreach ($errors as $pesan): ?><div><?= $e($pesan) ?></div><?php endforeach; ?>
          </div>
        <?php else: ?>
          <div class="laporan-cetak">
            <h2><strong>LAPORAN SEWA KENDARAAN</strong></h2>
            <p class="sub">Rekapitulasi transaksi penyewaan kendaraan</p>
            <p><strong>Periode:</strong> <?= $e($tanggal($filter['tanggal_mulai'])) ?> s.d. <?= $e($tanggal($filter['tanggal_selesai'])) ?></p>

            <div class="ringkasan">
              <div>Total Pembayaran Sewa (Valid)<strong><?= $rupiah($total_pembayaran_sewa ?? 0) ?></strong></div>
              <div>Total Denda<strong><?= $rupiah($total_denda ?? 0) ?></strong></div>
              <div>Jumlah Transaksi<strong><?= count($laporan) ?> transaksi</strong></div>
            </div>

            <div class="table-responsive">
              <table class="table table-bordered">
                <thead>
                  <tr>
                    <th>No.</th><th>Kode Sewa</th><th>Penyewa</th><th>Tanggal Mulai</th>
                    <th>Tanggal Selesai</th><th>Waktu Ambil</th><th>Jumlah Kendaraan</th>
                    <th>Status</th><th>Pembayaran Valid</th><th>Total Denda</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (!$laporan): ?>
                    <tr><td colspan="10" class="text-center">Tidak terdapat transaksi pada periode ini.</td></tr>
                  <?php endif; ?>
                  <?php foreach ($laporan as $i => $baris): ?>
                    <tr>
                      <td><?= $i + 1 ?></td>
                      <td><?= $e($baris['kode_sewa'] ?? '') ?></td>
                      <td><?= $e($baris['nm_lngkp'] ?? '') ?><br><small><?= $e($baris['user_plg'] ?? '') ?></small></td>
                      <td><?= $e($baris['tgl_mulai'] ?? '') ?></td>
                      <td><?= $e($baris['tgl_selesai'] ?? '') ?></td>
                      <td><?= $e($baris['wkt_ambil'] ?? '') ?></td>
                      <td class="text-center"><?= (int) ($baris['jumlah_kendaraan'] ?? 0) ?></td>
                      <td><?= $e($baris['status_sewa'] ?? '') ?></td>
                      <td class="text-right"><?= $rupiah($baris['total_pembayaran_valid'] ?? 0) ?></td>
                      <td class="text-right"><?= $rupiah($baris['total_denda'] ?? 0) ?></td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>
        <?php endif; ?>

        <div class="no-print text-center">
          <?php if (!$errors): ?>
            <button type="button" class="btn btn-primary" onclick="window.print()">
              <i class="fa fa-print"></i> Cetak / Simpan sebagai PDF
            </button>
          <?php endif; ?>
          <a href="<?= $e(site_url('admin/laporan/sewa') . '?' . http_build_query($filter)) ?>" class="btn btn-default">
            <i class="fa fa-arrow-left"></i> Kembali ke Laporan
          </a>
        </div>

      </div>
    </div>
  </section>
</div>

<?php require APPPATH . 'views/templates/footer.php'; ?>
