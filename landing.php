<?php
if (session_status() === PHP_SESSION_NONE) session_start();

$header = "Landing Page";
include 'header.php';
?>

<link rel="stylesheet" href="styles/landing.css">

<!-- HERO SECTION -->
<section class="hero position-relative overflow-hidden">
    <div class="hero-bg-accent-1"></div>
    <div class="hero-bg-accent-2"></div>

    <div class="container position-relative z-1">
        <div class="row align-items-center g-5">
            
            <!-- Hero Text -->
            <div class="col-lg-6 text-center text-lg-start">
                <span class="badge rounded-pill bg-white text-success px-3 py-2 mb-3 shadow-sm fw-bold alert-badge">
                    <i class="bi bi-rocket-takeoff-fill me-1"></i>
                    PMB Tahun Ajaran 2024/2025 Dibuka!
                </span>

                <h1 class="display-5 fw-extrabold text-white mb-3 line-height-sm">
                    Raih Impianmu Bersama <span class="text-highlight">SIGMA UNIV</span>
                </h1>

                <p class="lead text-white opacity-90 mb-4 pe-lg-5">
                    Platform pendaftaran online yang modern, transparan, dan mudah digunakan.
                    Mulai perjalanan akademikmu di sini dengan ceria.
                </p>

                <div class="d-flex flex-column flex-sm-row justify-content-center justify-content-lg-start gap-3">
                    <a href="auth/register.php" class="btn btn-light-success btn-lg px-4 fw-bold shadow">
                        Daftar Sekarang <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                    <a href="#tentang" class="btn btn-outline-light btn-lg px-4">
                        Pelajari Lebih Lanjut
                    </a>
                </div>
            </div>

            <!-- Hero Image -->
            <div class="col-lg-6">
                <div class="hero-img-wrapper text-center shadow-lg rounded-4 p-2 bg-white-op">
                    <img src="images/Banner.jpg" class="img-fluid rounded-4" alt="Semangat Mahasiswa SIGMA">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- TENTANG SECTION -->
<section id="tentang" class="py-6 bg-white">
    <div class="container py-4">
        <div class="row justify-content-center text-center mb-5">
            <div class="col-md-8">
                <h2 class="section-title fw-bold mb-3">Apa itu SIGMA SPMB?</h2>
                <p class="text-muted fs-5">
                    SIGMA (Sistem Integrasi Mahasiswa) hadir sebagai solusi pendaftaran terpadu
                    yang memudahkan calon peserta didik baru untuk bergabung tanpa ribet.
                    Proses seleksi efisien, dari mana saja, kapan saja.
                </p>
            </div>
        </div>  

        <div class="row g-4 text-center">
            <div class="col-md-4">
                <div class="icon-feat bg-light-cyan text-cyan mb-3 mx-auto">
                    <i class="bi bi-cloud-arrow-up-fill"></i>
                </div>
                <h5>Full Online</h5>
                <p class="text-muted text-sm">Isi data & unggah berkas langsung dari gadget Anda.</p>
            </div>

            <div class="col-md-4">
                <div class="icon-feat bg-light-success text-success mb-3 mx-auto">
                    <i class="bi bi-shield-check-fill"></i>
                </div>
                <h5>Transparan</h5>
                <p class="text-muted text-sm">Pantau status pendaftaran secara real-time.</p>
            </div>

            <div class="col-md-4">
                <div class="icon-feat bg-light-warning text-warning mb-3 mx-auto">
                    <i class="bi bi-clock-history"></i>
                </div>
                <h5>Cepat & Efisien</h5>
                <p class="text-muted text-sm">Proses verifikasi yang terukur dan efisien.</p>
            </div>
        </div>
    </div>
</section>

<!-- JALUR PENDAFTARAN -->
<section id="jalur" class="py-6 bg-light-happy">
    <div class="container py-4">
        <div class="text-center mb-5">
            <h2 class="section-title fw-bold">Jalur Pendaftaran</h2>
            <p class="text-muted">Pilih jalur yang paling sesuai dengan kualifikasimu.</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5 col-xl-4">
                <div class="card card-jalur-modern p-5 text-center border-0 shadow-sm h-100 d-flex flex-column">
                    <div class="icon-jalur-bright mb-4">
                        <i class="bi bi-mortarboard-fill"></i>
                    </div>

                    <h4 class="fw-bold mb-2">Mahasiswa Baru</h4>

                    <p class="text-muted mb-4 flex-grow-1">
                        Jalur seleksi akademik standar menggunakan Tes Potensi Akademik
                        dan wawancara online.
                    </p>

                    <a href="auth/register.php" class="btn btn-cyan btn-lg w-100 fw-semibold rounded-pill py-2">
                        Pilih Jalur Ini <i class="bi bi-chevron-right ms-1 text-xs"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>  

<?php include_once 'footer.php'; ?>     