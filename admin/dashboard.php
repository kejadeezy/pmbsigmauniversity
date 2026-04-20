<?php 
session_start(); 
include '../auth/koneksi.php'; 

if (!isset($_SESSION['sesi'])) { 
    echo "<script>alert('Silahkan Login Terlebih Dahulu!'); window.location='login.php';</script>"; 
    exit; 
} 

$header = "- Dashboard"; 
include_once '../sidebar.php'; 

$nama_admin = $_SESSION['nama'] ?? "Admin"; 

/* GREETING */ 
$greetingClass = "greet-admin"; 
$greetingText  = "Kelola data pendaftaran, pantau statistik seleksi, dan atur bank soal dengan mudah melalui panel ini."; 

/* HITUNG DATA */ 
$q_seleksi  = mysqli_query($db, "SELECT COUNT(*) AS total FROM pendaftaran WHERE status='Masih Seleksi'"); 
$num_seleksi = mysqli_fetch_assoc($q_seleksi)['total'] ?? 0; 

$q_diterima = mysqli_query($db, "SELECT COUNT(*) AS total FROM pendaftaran WHERE status='Diterima'"); 
$num_diterima = mysqli_fetch_assoc($q_diterima)['total'] ?? 0; 

$q_ditolak  = mysqli_query($db, "SELECT COUNT(*) AS total FROM pendaftaran WHERE status='Tidak Diterima'"); 
$num_ditolak = mysqli_fetch_assoc($q_ditolak)['total'] ?? 0; 
?>

<link rel="stylesheet" href="../styles/admin/dashboard.css">

<div class="dashboard-wrapper py-5">
    <div class="container-fluid px-4">
        
        <div class="row mb-4">
            <div class="col-12">
                <div class="hero-card <?= $greetingClass ?> p-5 position-relative overflow-hidden shadow-sm">
                    <div class="circle-ornament ornament-1"></div>
                    <div class="circle-ornament ornament-2"></div>
                    
                    <div class="row align-items-center position-relative z-1">
                        <div class="col-md-9 text-center text-md-start">
                            <span class="badge bg-white text-admin-primary mb-3 px-3 py-2 rounded-pill fw-bold shadow-sm">
                                <i class="bi bi-shield-lock-fill me-1"></i> Administrator Panel
                            </span>
                            <h2 class="display-6 fw-bold mb-2 text-white">
                                Halo, <span class="text-warning"><?= htmlspecialchars($nama_admin) ?></span>!
                            </h2>
                            <p class="lead text-white opacity-90 mb-0" style="font-size: 1.1rem;">
                                <?= $greetingText ?>
                            </p>
                        </div>
                        <div class="col-md-3 d-none d-md-flex justify-content-end">
                            <i class="bi bi-speedometer2 display-1 text-white opacity-50 hero-icon"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-xl-4 col-md-6">
                <div class="stat-card card border-0 h-100 p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h6 class="text-muted fw-bold mb-1">Masih Seleksi</h6>
                            <h3 class="fw-bold text-dark mb-0"><?= $num_seleksi ?> <span class="fs-6 fw-normal text-muted">Siswa</span></h3>
                        </div>
                        <div class="icon-box bg-light-primary text-primary">
                            <i class="bi-hourglass-split fs-3"></i>
                        </div>
                    </div>
                    <a href="siswa_seleksi.php" class="btn btn-outline-primary btn-sm rounded-pill w-100 fw-bold mt-auto">
                        Lihat Data <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
            
            <div class="col-xl-4 col-md-6">
                <div class="stat-card card border-0 h-100 p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h6 class="text-muted fw-bold mb-1">Siswa Lulus</h6>
                            <h3 class="fw-bold text-dark mb-0"><?= $num_diterima ?> <span class="fs-6 fw-normal text-muted">Siswa</span></h3>
                        </div>
                        <div class="icon-box bg-light-success text-success">
                            <i class="bi bi-person-check-fill fs-3"></i>
                        </div>
                    </div>
                    <a href="siswa_diterima.php" class="btn btn-outline-success btn-sm rounded-pill w-100 fw-bold mt-auto">
                        Lihat Data <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
            
            <div class="col-xl-4 col-md-6">
                <div class="stat-card card border-0 h-100 p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h6 class="text-muted fw-bold mb-1">Tidak Lulus</h6>
                            <h3 class="fw-bold text-dark mb-0"><?= $num_ditolak ?> <span class="fs-6 fw-normal text-muted">Siswa</span></h3>
                        </div>
                        <div class="icon-box bg-light-danger text-danger">
                            <i class="bi bi-person-x-fill fs-3"></i>
                        </div>
                    </div>
                    <a href="siswa_ditolak.php" class="btn btn-outline-danger btn-sm rounded-pill w-100 fw-bold mt-auto">
                        Lihat Data <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12">
                <div class="card soal-card border-0 p-4">
                    <div class="row align-items-center">
                        <div class="col-md-8 mb-3 mb-md-0 d-flex align-items-center">
                            <div class="icon-box bg-white text-admin-primary me-4 shadow-sm" style="width: 60px; height: 60px;">
                                <i class="bi bi-journal-bookmark-fill fs-2"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold text-white mb-1">Manajemen Bank Soal</h5>
                                <p class="text-white opacity-75 mb-0 small">Kelola, tambah, atau perbarui soal ujian seleksi untuk calon mahasiswa baru.</p>
                            </div>
                        </div>
                        <div class="col-md-4 text-md-end d-flex gap-2 justify-content-md-end">
                            <a href="soal_admin.php" class="btn btn-light rounded-pill fw-bold px-4">
                                Kelola Soal
                            </a>
                            <a href="soal_tambah.php" class="btn btn-warning rounded-pill fw-bold px-4 text-dark">
                                <i class="bi bi-plus-lg me-1"></i> Tambah Soal
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>