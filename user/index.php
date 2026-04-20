<?php
session_start();
include_once '../auth/koneksi.php';

if (!isset($_SESSION['sesi'])) {
    echo "<script>
        alert('Silahkan Login Terlebih Dahulu!');
        window.location='../auth/login.php';
    </script>";
    exit;
}

$header = "Dashboard User   ";
include_once '../header.php';

$id_user   = $_SESSION['sesi'];
$nama_user = $_SESSION['nama'] ?? "Siswa";

/* DATA PENDAFTARAN */
$qDaftar = mysqli_query($db, "SELECT no_tes, status, nilai, nim FROM pendaftaran WHERE id_user='$id_user' LIMIT 1");
$dataDaftar = mysqli_fetch_assoc($qDaftar);

$no_tes = $dataDaftar['no_tes'] ?? null;
$status = $dataDaftar['status'] ?? null;
$nim    = $dataDaftar['nim'] ?? null;

/* CEK SUDAH UJIAN */
$sudahUjian = false;
if (!empty($no_tes)) {
    $cekUjian = mysqli_query($db, "SELECT id FROM ujian_jawaban WHERE no_tes='$no_tes' LIMIT 1");
    $sudahUjian = mysqli_num_rows($cekUjian) > 0;
}

/* LOGIK GREETING & ICON */
$config = [
    'class' => 'greet-default',
    'icon'  => 'bi-rocket-takeoff-fill',
    'text'  => 'Lengkapi data pendaftaranmu sekarang untuk memulai proses seleksi.'
];

if ($nim) {
    $config = ['class' => 'greet-mahasiswa', 'icon' => 'bi-mortarboard-fill', 'text' => 'Selamat, kamu resmi menjadi bagian dari Universitas SIGMA!'];
} elseif ($sudahUjian && $status === "Diterima") {
    $config = ['class' => 'greet-lulus', 'icon' => 'bi-patch-check-fill', 'text' => 'Hasil seleksi: LULUS. Segera lakukan daftar ulang.'];
} elseif ($sudahUjian && $status !== "Diterima") {
    $config = ['class' => 'greet-gagal', 'icon' => 'bi-info-circle-fill', 'text' => 'Hasil seleksi telah keluar. Tetap semangat dan pantang menyerah.'];
} elseif (!empty($no_tes)) {
    $config = ['class' => 'greet-ujian', 'icon' => 'bi-pencil-square', 'text' => 'Pendaftaran aktif. Silakan ikuti ujian seleksi sesuai jadwal.'];
}
?>

<link href="/webusk/styles/user/index.css" rel="stylesheet">

<div class="dashboard-wrapper py-5">
    <div class="container">
        
        <div class="marquee-container mb-4">
            <div class="marquee-content d-flex align-items-center">
                <div class="marquee-icon">
                    <i class="bi bi-megaphone-fill"></i>
                </div>
                <div class="marquee-text">
                    <span>Pendaftaran T.A 2026/2027 Telah Dibuka • Gunakan Jalur Prestasi untuk Bebas Tes Akademik • Hubungi Helpdesk jika mengalami kendala sistem.</span>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="hero-card <?= $config['class'] ?> p-5 mb-4 position-relative overflow-hidden">
                    <div class="circle-ornament ornament-1"></div>
                    <div class="circle-ornament ornament-2"></div>

                    <div class="row align-items-center position-relative z-1">
                        <div class="col-md-9 text-center text-md-start">
                            <span class="badge bg-white text-cyan mb-3 px-3 py-2 rounded-pill fw-bold shadow-sm">
                                <i class="bi bi-stars me-1"></i> SPMB ONLINE 2026
                            </span>
                            <h1 class="display-5 fw-bold mb-2 text-white">
                                Halo, <span class="text-sigma-yellow"><?= htmlspecialchars($nama_user) ?></span>!
                            </h1>
                            <p class="lead text-white opacity-90 mb-0"><?= $config['text'] ?></p>
                        </div>
                        <div class="col-md-3 d-none d-md-flex justify-content-end">
                            <i class="bi <?= $config['icon'] ?> display-1 text-white opacity-50 hero-icon"></i>
                        </div>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="info-card card border-0 p-4 h-100">
                            <div class="d-flex align-items-center mb-3">
                                <div class="icon-box bg-light-cyan text-cyan me-3">
                                    <i class="bi bi-calendar-event"></i>
                                </div>
                                <h6 class="fw-bold mb-0 text-dark">Jadwal Penting</h6>
                            </div>
                            <ul class="list-unstyled mb-0 text-muted small">
                                <li class="mb-2 d-flex align-items-center">
                                    <i class="bi bi-dot text-cyan fs-4 me-1"></i> Penutupan: 30 Mei 2026
                                </li>
                                <li class="d-flex align-items-center">
                                    <i class="bi bi-dot text-cyan fs-4 me-1"></i> Pengumuman: 15 Juni 2026
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-card card border-0 p-4 h-100">
                            <div class="d-flex align-items-center mb-3">
                                <div class="icon-box bg-light-yellow text-warning me-3">
                                    <i class="bi bi-headset"></i>
                                </div>
                                <h6 class="fw-bold mb-0 text-dark">Help Center</h6>
                            </div>
                            <p class="small text-muted mb-3">Butuh bantuan? Tim SIGMA siap membantu proses pendaftaran Anda.</p>
                            <a href="#" class="btn-link-cyan fw-bold text-decoration-none">
                                Hubungi Admin <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="tracker-card card border-0 p-4">
                    <h5 class="fw-bold mb-4 text-dark border-bottom pb-3">Status Pendaftaran</h5>
                    
                    <div class="status-content">
                        <?php if (empty($no_tes)): ?>
                            <div class="empty-state text-center py-4">
                                <img src="https://cdn-icons-png.flaticon.com/512/7486/7486747.png" alt="Empty" width="80" class="mb-3 opacity-75">
                                <h6 class="fw-bold text-dark">Belum Mendaftar</h6>
                                <p class="text-muted small mb-4">Anda belum mengisi formulir pendaftaran mahasiswa baru.</p>
                                <a href="pendaftaran.php" class="btn btn-cyan rounded-pill w-100 py-2 fw-bold shadow-sm">
                                    Isi Formulir Sekarang
                                </a>
                            </div>

                        <?php elseif ($nim): ?>
                            <div class="success-state text-center py-4">
                                <div class="icon-circle-bg bg-emerald mx-auto text-white mb-3 shadow-sm">
                                    <i class="bi bi-mortarboard-fill fs-3"></i>
                                </div>
                                <h6 class="fw-bold text-dark mb-1">Selamat Datang, Mahasiswa!</h6>
                                <p class="text-muted small mb-4">NIM Anda: <span class="badge bg-light text-dark border px-2 py-1"><?= htmlspecialchars($nim) ?></span></p>
                                <a href="status.php" class="btn btn-outline-cyan rounded-pill w-100 py-2 fw-bold">
                                    Detail Mahasiswa
                                </a>
                            </div>

                        <?php else: ?>
                            <div class="process-timeline">
                                <div class="timeline-step active">
                                    <div class="step-indicator">
                                        <i class="bi bi-check-circle-fill text-cyan"></i>
                                    </div>
                                    <div class="step-content">
                                        <h6 class="fw-bold mb-1">Biodata & Berkas</h6>
                                        <p class="text-muted small mb-0">No. Tes: <span class="fw-bold text-dark"><?= htmlspecialchars($no_tes) ?></span></p>
                                    </div>
                                </div>

                                <div class="timeline-step <?= $sudahUjian ? 'active' : '' ?>">
                                    <div class="step-indicator">
                                        <i class="bi <?= $sudahUjian ? 'bi-check-circle-fill text-cyan' : 'bi-circle text-muted' ?>"></i>
                                    </div>
                                    <div class="step-content w-100">
                                        <h6 class="fw-bold mb-1">Ujian Seleksi Online</h6>
                                        <?php if (!$sudahUjian): ?>
                                            <a href="ujian_login.php" class="btn btn-cyan rounded-pill w-100 mt-2 py-2 fw-bold shadow-sm text-center" style="font-size: 0.85rem;">
                                                Mulai Ujian Sekarang
                                            </a>
                                        <?php else: ?>
                                            <p class="text-muted small mb-0">Ujian telah diselesaikan.</p>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <div class="timeline-step <?= ($status === "Diterima") ? 'active' : '' ?> last-step">
                                    <div class="step-indicator">
                                        <i class="bi <?= ($status === "Diterima") ? 'bi-patch-check-fill text-emerald' : 'bi-circle text-muted' ?>"></i>
                                    </div>
                                    <div class="step-content w-100">
                                        <h6 class="fw-bold mb-1">Pengumuman & Daftar Ulang</h6>
                                        <?php if ($status === "Diterima" && !$nim): ?>
                                            <a href="daftar_ulang.php" class="btn btn-warning rounded-pill w-100 mt-2 py-2 fw-bold text-dark shadow-sm text-center" style="font-size: 0.85rem;">
                                                Proses Daftar Ulang
                                            </a>
                                        <?php elseif (!$status): ?>
                                             <p class="text-muted small mb-0">Menunggu hasil seleksi.</p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once '../footer.php'; ?>