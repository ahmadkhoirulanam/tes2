<?php
@session_start();

/**
 * Asumsi:
 * - $toko → array('nama_toko' => ..., 'alamat_toko' => ...)
 * - $lihat → punya method member_edit($id)
 * - $_SESSION['admin']['id_member'] & $_SESSION['level'] diset saat login
 */

$id     = $_SESSION['admin']['id_member'] ?? null;
$level  = isset($_SESSION['level']) ? (int)$_SESSION['level'] : 0; // 1 = full access
$isAdmin = ($level === 1);

// Ambil profil (jika tersedia)
$hasil_profil = [];
if ($id && isset($lihat) && method_exists($lihat, 'member_edit')) {
    $hasil_profil = $lihat->member_edit($id);
}

// Helper aman untuk output
function e($s)
{
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}
?>
<!-- Sidebar -->
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.php">
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-cash-register"></i>
        </div>
        <div class="sidebar-brand-text mx-3">TB Pak Dar<sup></sup></div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->
    <li class="nav-item active">
        <a class="nav-link" href="index.php">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- ===================== Data Master (SELALU ADA) ===================== -->
    <li class="nav-item active">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="true"
            aria-controls="collapseTwo">
            <i class="fas fa-fw fa-database"></i>
            <span>Data Master</span>
        </a>
        <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item" href="index.php?page=barang">Barang</a>
                <a class="collapse-item" href="index.php?page=kategori">Kategori</a>
                <!-- Jika nanti butuh "User" khusus admin, bisa aktifkan dan bungkus dengan if ($isAdmin) -->
                <!-- <?php if ($isAdmin): ?> <a class="collapse-item" href="index.php?page=user">User</a> <?php endif; ?> -->
            </div>
        </div>
    </li>

    <!-- ===================== Transaksi (SELALU ADA) ===================== -->
    <li class="nav-item active">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapse3" aria-expanded="true"
            aria-controls="collapse3">
            <i class="fas fa-fw fa-desktop"></i>
            <span>Transaksi</span>
        </a>
        <div id="collapse3" class="collapse" aria-labelledby="heading3" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item" href="index.php?page=jual">Transaksi Jual</a>
                <?php if ($isAdmin): ?>
                    <a class="collapse-item" href="index.php?page=laporan">Laporan Penjualan</a>
                <?php endif; ?>
            </div>
        </div>
    </li>

    <hr class="sidebar-divider">

    <!-- ===================== Pengaturan Toko (HANYA ADMIN) ===================== -->
    <?php if ($isAdmin): ?>
        <li class="nav-item active">
            <a class="nav-link" href="index.php?page=pengaturan">
                <i class="fas fa-fw fa-cogs"></i>
                <span>Pengaturan Toko</span>
            </a>
        </li>
    <?php endif; ?>

    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>
<!-- End of Sidebar -->

<!-- Content Wrapper -->
<div id="content-wrapper" class="d-flex flex-column">

    <!-- Main Content -->
    <div id="content">

        <!-- Topbar -->
        <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

            <!-- Sidebar Toggle (Topbar) -->
            <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                <i class="fa fa-bars"></i>
            </button>

            <h5 class="d-lg-block d-none mt-2">
                <b><?php echo e($toko['nama_toko'] ?? 'Nama Toko'); ?>, <?php echo e($toko['alamat_toko'] ?? 'Alamat Toko'); ?></b>
            </h5>

            <!-- Topbar Navbar -->
            <ul class="navbar-nav ml-auto">

                <!-- Indikator Level (opsional) -->
                <li class="nav-item d-none d-lg-flex align-items-center mr-3">
                    <span class="badge badge-info">
                        <?php
                        // 1 = Pimpinan, 2 = Kasir, lainnya = Pengguna
                        echo e($level === 1 ? 'Pimpinan' : ($level === 2 ? 'Kasir' : 'Pengguna'));
                        ?>
                    </span>
                </li>


                <!-- User Dropdown -->
                <li class="nav-item dropdown no-arrow">
                    <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <img class="img-profile rounded-circle"
                            src="assets/img/user/<?php echo e($hasil_profil['gambar'] ?? 'default.png'); ?>">
                        <span class="mr-2 d-none d-lg-inline text-gray-600 small ml-2">
                            <?php echo e($hasil_profil['nm_member'] ?? 'User'); ?>
                        </span>
                        <i class="fas fa-angle-down"></i>
                    </a>
                    <!-- Dropdown - User Information -->
                    <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                        aria-labelledby="userDropdown">
                        <?php if ($isAdmin): ?>
                            <a class="dropdown-item" href="index.php?page=user">
                                <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                                Profile
                            </a>
                            <div class="dropdown-divider"></div>
                        <?php endif; ?>
                        <a class="dropdown-item" href="logout.php">
                            <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                            Logout
                        </a>
                    </div>
                </li>
            </ul>
        </nav>
        <!-- End of Topbar -->

        <!-- Begin Page Content -->
        <div class="container-fluid">