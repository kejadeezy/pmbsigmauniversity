<?php 
$header = "Login Akun";
include_once '../header.php';
?>  

<link rel="stylesheet" href="../styles/login.css">

<section class="login-wrapper py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-xl-9">

                <div class="card login-card shadow-lg border-0 overflow-hidden">
                    <div class="row g-0">

                        <div class="col-md-6 login-left d-none d-md-flex align-items-center justify-content-center p-5">
                            <div class="illustration-wrapper text-center text-white">
                                <img src="../images/login.svg" alt="Ilustrasi Login" class="img-fluid mb-4" style="max-height: 200px; filter: drop-shadow(0 10px 15px rgba(0,0,0,0.1));">
                            </div>
                        </div>

                        <div class="col-md-6 p-5">
                            <div class="form-header mb-4">
                                <h3 class="fw-bold text-dark mb-2">Login Akun <span class="text-cyan">SIGMA</span></h3>
                                <p class="text-muted text-sm">Masukkan nama lengkap dan password Anda yang telah terdaftar.</p>
                            </div>

                            <form method="POST" action="cek_login.php">
                                
                                <div class="mb-3">
                                    <label class="form-label fw-semibold text-sm">Nama Lengkap</label>
                                    <div class="input-group-custom">
                                        <i class="bi bi-person input-icon"></i>
                                        <input type="text" 
                                               class="form-control form-control-custom" 
                                               name="name" 
                                               placeholder="Masukkan nama lengkap" 
                                               required>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label fw-semibold text-sm">Password</label>
                                    <div class="input-group-custom">
                                        <i class="bi bi-lock input-icon"></i>
                                        <input type="password" 
                                               class="form-control form-control-custom" 
                                               name="pass" 
                                               placeholder="Masukkan password" 
                                               required>
                                    </div>
                                </div>

                                <button type="submit" name="submit" class="btn btn-login w-100 mb-4">
                                    Masuk Sekarang <i class="bi bi-box-arrow-in-right ms-2"></i>
                                </button>

                                <p class="text-center mb-0 text-muted text-sm">
                                    Belum punya akun? <a href="register.php" class="text-cyan fw-bold text-decoration-none hover-link">Daftar di sini</a>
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