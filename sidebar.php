<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Proteksi Admin
if (empty($_SESSION['sesi']) || $_SESSION['type'] !== 'admin') {
    header("Location: /webusk/auth/login.php");
    exit();
}

// Deteksi halaman aktif
$current_page = basename($_SERVER['PHP_SELF']);
$siswa_pages = ['siswa_seleksi.php', 'siswa_diterima.php', 'siswa_ditolak.php'];
$is_siswa = in_array($current_page, $siswa_pages);
?>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<link href="/webusk/styles/sidebar.css" rel="stylesheet">

<div class="wrapper-sigma d-flex">
    <aside class="sidebar-sigma shadow-sm d-flex flex-column bg-white">
        <div class="sidebar-header p-4 border-bottom">
            <a href="/webusk/admin/dashboard.php" class="text-decoration-none d-flex align-items-center gap-2">
                <img src="/webusk/images/SIGMA.png" alt="Logo" height="35">
                <span class="brand-text fw-bold text-dark">Admin <span class="text-cyan">SIGMA</span></span>
            </a>
        </div>

        <div class="sidebar-nav flex-grow-1 p-3">
            <small class="text-uppercase fw-bold text-muted x-small ps-2 mb-2 d-block">Main Menu</small>
            
            <ul class="nav flex-column gap-2">
                <li class="nav-item">
                    <a href="/webusk/admin/dashboard.php" class="nav-link <?= ($current_page == 'dashboard.php') ? 'active' : '' ?>">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-grid-1x2-fill me-3"></i> Dashboard
                        </div>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="/webusk/admin/pengguna.php" class="nav-link <?= ($current_page == 'pengguna.php') ? 'active' : '' ?>">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-people-fill me-3"></i> Pengguna
                        </div>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link d-flex justify-content-between align-items-center <?= $is_siswa ? 'active' : '' ?>"  
                        href="#siswaDrop"
                        data-bs-toggle="collapse"
                        role="button"
                        aria-expanded="<?= $is_siswa ? 'true' : 'false' ?>"
                        aria-controls="siswaDrop">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-file-earmark-person-fill me-3"></i> Data Siswa
                        </div>
                        <i class="bi bi-chevron-down x-small transition-rotate"></i>
                    </a>
                    
                    <div class="collapse <?= $is_siswa ? 'show' : '' ?>" id="siswaDrop">
                        <ul class="nav flex-column sub-menu-container mt-2">
                            <li>
                                <a href="/webusk/admin/siswa_seleksi.php" class="nav-link-sub <?= ($current_page == 'siswa_seleksi.php') ? 'active-sub' : '' ?>">
                                    <i class="bi bi-hourglass-split me-2"></i> Masih Seleksi
                                </a>
                            </li>
                            <li>
                                <a href="/webusk/admin/siswa_diterima.php" class="nav-link-sub <?= ($current_page == 'siswa_diterima.php') ? 'active-sub' : '' ?>">
                                    <i class="bi bi-patch-check me-2"></i> Siswa Lulus
                                </a>
                            </li>
                            <li>
                                <a href="/webusk/admin/siswa_ditolak.php" class="nav-link-sub <?= ($current_page == 'siswa_ditolak.php') ? 'active-sub' : '' ?>">
                                    <i class="bi bi-x-circle me-2"></i> Tidak Lulus
                                </a>
                            </li>
                        </ul>
                    </div>
                </li> 

                <li class="nav-item">
                    <a href="/webusk/admin/soal_admin.php" class="nav-link <?= ($current_page == 'soal_admin.php') ? 'active' : '' ?>">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-journal-check me-3"></i> Bank Soal
                        </div>
                    </a>
                </li>
            </ul>
        </div>

        <div class="sidebar-footer p-3 bg-light border-top">
            <div class="d-flex align-items-center p-2 mb-3 rounded bg-white border border-light">
                <div class="avatar-sm bg-cyan-light text-cyan rounded-circle d-flex align-items-center justify-content-center me-2">
                    <i class="bi bi-person-fill"></i>
                </div>
                <div class="overflow-hidden">
                    <p class="mb-0 fw-semibold text-truncate small"><?= htmlspecialchars($_SESSION['nama'] ?? 'Admin') ?></p>
                    <p class="mb-0 text-muted x-small">Administrator</p>
                </div>
            </div>
            <a href="/webusk/auth/logout.php" class="btn btn-logout-sigma w-100 py-2">
                <i class="bi bi-box-arrow-right"></i> Keluar
            </a>
        </div>
    </aside>

    <main class="main-content flex-grow-1">

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>