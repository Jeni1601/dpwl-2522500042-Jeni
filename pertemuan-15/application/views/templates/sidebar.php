```php
<?php
// P14
$routeAktif = trim((string) ($_GET['route'] ?? ''), '/');

$isDashboard = $routeAktif === 'admin' || $routeAktif === '';
$isLaporan = str_starts_with($routeAktif, 'admin/laporan/');
?>

<!-- Left side column. contains the logo and sidebar -->
<aside class="main-sidebar">

    <!-- sidebar -->
    <section class="sidebar">

        <!-- Sidebar user panel -->
        <div class="user-panel">
            <div class="pull-left image">
                <img src="<?= $adminlte_url . 'dist/img/user2-160x160.jpg' ?>"
                     class="img-circle"
                     alt="User Image">
            </div>

            <div class="pull-left info">
                <p>
                    Login sebagai:
                    <strong>
                        <?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?>
                    </strong>
                </p>

                <a href="#">
                    <i class="fa fa-circle text-success"></i> Online
                </a>
            </div>
        </div>

        <!-- Search form -->
        <form action="#" method="get" class="sidebar-form">
            <div class="input-group">
                <input type="text"
                       name="q"
                       class="form-control"
                       placeholder="Search...">

                <span class="input-group-btn">
                    <button type="submit"
                            name="search"
                            id="search-btn"
                            class="btn btn-flat">
                        <i class="fa fa-search"></i>
                    </button>
                </span>
            </div>
        </form>
        <!-- /.search form -->

        <!-- Sidebar Menu -->
        <ul class="sidebar-menu" data-widget="tree">

            <li class="header">MENU ADMIN</li>

            <!-- Dashboard -->
            <li class="<?= $isDashboard ? 'active' : '' ?>">
                <a href="<?= htmlspecialchars(site_url('admin'), ENT_QUOTES, 'UTF-8') ?>">
                    <i class="fa fa-dashboard"></i>
                    <span>Dashboard Analistik</span>
                </a>
            </li>

            <!-- Manajemen Admin -->
            <li>
                <a href="<?= htmlspecialchars(site_url('admin/madmin'), ENT_QUOTES, 'UTF-8') ?>">
                    <i class="fa fa-users"></i>
                    <span>Manajemen Admin</span>
                </a>
            </li>

            <!-- Manajemen Kendaraan -->
            <li>
                <a href="<?= htmlspecialchars(site_url('admin/mobil'), ENT_QUOTES, 'UTF-8') ?>">
                    <i class="fa fa-car"></i>
                    <span>Manajemen Kendaraan</span>
                </a>
            </li>

            <!-- Manajemen Penyewa -->
            <li>
                <a href="<?= htmlspecialchars(site_url('admin/penyewa'), ENT_QUOTES, 'UTF-8') ?>">
                    <i class="fa fa-users"></i>
                    <span>Manajemen Penyewa</span>
                </a>
            </li>

            <!-- Verifikasi Pembayaran -->
            <li>
                <a href="<?= htmlspecialchars(site_url('admin/pembayaran'), ENT_QUOTES, 'UTF-8') ?>">
                    <i class="fa fa-money"></i>
                    <span>Verifikasi Pembayaran</span>
                </a>
            </li>

            <!-- Serah Terima -->
            <li>
                <a href="<?= htmlspecialchars(site_url('admin/serah-terima'), ENT_QUOTES, 'UTF-8') ?>">
                    <i class="fa fa-credit-card"></i>
                    <span>Serah Terima</span>
                </a>
            </li>

            <!-- Pelunasan Transaksi -->
            <li>
                <a href="<?= htmlspecialchars(site_url('admin/pembayaran/pelunasan'), ENT_QUOTES, 'UTF-8') ?>">
                    <i class="fa fa-key"></i>
                    <span>Pelunasan Transaksi</span>
                </a>
            </li>

            <!-- Pengembalian Kendaraan -->
            <li>
                <a href="<?= htmlspecialchars(site_url('admin/pengembalian'), ENT_QUOTES, 'UTF-8') ?>">
                    <i class="fa fa-undo"></i>
                    <span>Pengembalian Kendaraan</span>
                </a>
            </li>

            <!-- Denda Keterlambatan -->
            <li>
                <a href="<?= htmlspecialchars(site_url('admin/denda'), ENT_QUOTES, 'UTF-8') ?>">
                    <i class="fa fa-money"></i>
                    <span>Denda Keterlambatan</span>
                </a>
            </li>

            <!-- P14: Laporan -->
            <li class="treeview <?= $isLaporan ? 'active' : '' ?>">

                <a href="#">
                    <i class="fa fa-file-text-o"></i>
                    <span>Laporan</span>

                    <span class="pull-right-container">
                        <i class="fa fa-angle-left pull-right"></i>
                    </span>
                </a>

                <ul class="treeview-menu">

                    <!-- Laporan Sewa -->
                    <li class="<?= $routeAktif === 'admin/laporan/sewa' ? 'active' : '' ?>">
                        <a href="<?= htmlspecialchars(site_url('admin/laporan/sewa'), ENT_QUOTES, 'UTF-8') ?>">
                            <i class="fa fa-circle-o"></i>
                            <span>Laporan Sewa</span>
                        </a>
                    </li>

                </ul>
            </li>

            <!-- Logout -->
            <li>
                <form method="post"
                      action="<?= htmlspecialchars(site_url('auth/logout'), ENT_QUOTES, 'UTF-8') ?>"
                      style="margin:0;">

                    <button type="submit"
                            style="display:block; width:100%; padding:12px 5px 12px 15px; border:0; background:transparent; color:#b8c7ce; text-align:left;">

                        <i class="fa fa-sign-out"></i>
                        <span>Logout</span>

                    </button>
                </form>
            </li>

        </ul>
        <!-- /.sidebar-menu -->

    </section>
    <!-- /.sidebar -->

</aside>
```