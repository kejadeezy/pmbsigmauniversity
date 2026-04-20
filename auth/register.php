<?php 
$header = "Daftar Akun";
include_once '../header.php';
?>

<link rel="stylesheet" href="../assets/css/register.css">

<body>

<section class="register-wrapper py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-xl-9">

                <div class="card register-card shadow-lg border-0 overflow-hidden">
                    <div class="row g-0">

                        <div class="col-md-6 register-left d-none d-md-flex align-items-center justify-content-center p-5">
                            <div class="illustration-wrapper text-center text-white">
                                <img src="../images/register.svg" alt="Ilustrasi Daftar" class="img-fluid mb-4" style="max-height: 220px; filter: drop-shadow(0 10px 15px rgba(0,0,0,0.1));">
                            </div>
                        </div>

                        <div class="col-md-6 p-5">
                            <div class="form-header mb-4">
                                <h3 class="fw-bold text-dark mb-2">Daftar Akun <span class="text-cyan">SIGMA</span></h3>
                                <p class="text-muted text-sm">Buat akun untuk mengikuti proses seleksi penerimaan mahasiswa baru.</p>
                            </div>

                            <form action="../proses/proses_register.php" method="POST">
                                
                                <div class="mb-3">
                                    <label class="form-label fw-semibold text-sm">Nama Lengkap</label>
                                    <div class="input-group-custom">
                                        <i class="bi bi-person input-icon"></i>
                                        <input type="text" name="nama" class="form-control form-control-custom" placeholder="Masukkan nama lengkap" required>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label fw-semibold text-sm">Password</label>
                                    <div class="input-group-custom">
                                        <i class="bi bi-lock input-icon"></i>
                                        <input type="password" name="password" class="form-control form-control-custom" placeholder="Masukkan password" required>
                                    </div>
                                </div>

                                <button type="submit" name="submit" class="btn btn-register w-100 mb-4">
                                    Daftar Sekarang <i class="bi bi-arrow-right ms-2"></i>
                                </button>

                                <p class="text-center mb-0 text-muted text-sm">
                                    Sudah punya akun? <a href="login.php" class="text-cyan fw-bold text-decoration-none hover-link">Login di sini</a>
                                </p>

                            </form>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<?php include_once '../footer.php'; ?>

</body>