<?php
session_start();
include "../auth/koneksi.php";

if(!isset($_SESSION['sesi'])){
  echo "<script>alert('Silahkan Login Terlebih Dahulu!');window.location='login.php';</script>";
  exit;
}

$err = "";
if($_SERVER['REQUEST_METHOD']==='POST'){
  $pertanyaan = mysqli_real_escape_string($db, $_POST['pertanyaan']);
  $a = mysqli_real_escape_string($db, $_POST['a']);
  $b = mysqli_real_escape_string($db, $_POST['b']);
  $c = mysqli_real_escape_string($db, $_POST['c']);
  $d = mysqli_real_escape_string($db, $_POST['d']);
  $kunci = mysqli_real_escape_string($db, $_POST['kunci']);

  if($pertanyaan==""||$a==""||$b==""||$c==""||$d==""||!in_array($kunci,['A','B','C','D'])){
    $err="Semua field wajib diisi dan kunci harus A/B/C/D.";
  } else {
    mysqli_query($db, "INSERT INTO soal (pertanyaan,a,b,c,d,kunci)
    VALUES ('$pertanyaan','$a','$b','$c','$d','$kunci')");
    header("Location: soal_admin.php");
    exit;
  }
}

$header="- Tambah Soal";
include "../sidebar.php";
?>

<link rel="stylesheet" href="../styles/admin/soal_tambah.css">

<div class="dashboard-wrapper py-4">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">

                <div class="hero-card greet-admin p-3 mb-4 position-relative overflow-hidden shadow-sm">
                    <div class="circle-ornament ornament-1"></div>
                    <div class="circle-ornament ornament-2"></div>
                    
                    <div class="d-flex align-items-center position-relative z-1">
                        <div class="icon-box-header bg-white text-admin-primary me-3 shadow-sm">
                            <i class="bi bi-plus-square fs-3"></i>
                        </div>
                        <div>
                            <span class="badge bg-white text-admin-primary mb-1 px-2 py-1 rounded-pill fw-bold shadow-sm" style="font-size: 0.7rem;">
                                <i class="bi bi-journal-plus me-1"></i> Entri Data
                            </span>
                            <h5 class="fw-bold text-white mb-0">Tambah Soal Baru</h5>
                            <p class="text-white opacity-90 mb-0" style="font-size: 0.8rem;">Tambahkan pertanyaan dan pilihan jawaban untuk bank soal seleksi.</p>
                        </div>
                    </div>
                </div>

                <div class="card main-card border-0 p-4 shadow-sm">

                    <?php if($err): ?>
                        <div class="alert alert-danger d-flex align-items-center rounded-3 border-0 shadow-sm" role="alert">
                            <i class="bi bi-exclamation-triangle-fill fs-4 me-3"></i>
                            <div><?= $err ?></div>
                        </div>
                    <?php endif; ?>

                    <form method="post">

                        <div class="mb-4">
                            <label class="form-label text-muted small fw-bold mb-1">Pertanyaan Soal</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 align-items-start pt-2"><i class="bi bi-chat-left-text text-muted"></i></span>
                                <textarea name="pertanyaan" class="form-control border-start-0 ps-0 custom-input" rows="4" placeholder="Tuliskan pertanyaan di sini..." required></textarea>
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-bold mb-1">Pilihan A</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light fw-bold text-admin-primary border-end-0">A</span>
                                    <input type="text" name="a" class="form-control border-start-0 ps-0 custom-input" placeholder="Jawaban A..." required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-bold mb-1">Pilihan B</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light fw-bold text-admin-primary border-end-0">B</span>
                                    <input type="text" name="b" class="form-control border-start-0 ps-0 custom-input" placeholder="Jawaban B..." required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-bold mb-1">Pilihan C</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light fw-bold text-admin-primary border-end-0">C</span>
                                    <input type="text" name="c" class="form-control border-start-0 ps-0 custom-input" placeholder="Jawaban C..." required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-bold mb-1">Pilihan D</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light fw-bold text-admin-primary border-end-0">D</span>
                                    <input type="text" name="d" class="form-control border-start-0 ps-0 custom-input" placeholder="Jawaban D..." required>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label text-muted small fw-bold mb-1">Kunci Jawaban</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="bi bi-key-fill text-warning"></i></span>
                                <select name="kunci" class="form-select border-start-0 ps-0 custom-input fw-bold" required>
                                    <option value="">- Pilih Kunci Benar -</option>
                                    <option value="A">Jawaban Benar adalah A</option>
                                    <option value="B">Jawaban Benar adalah B</option>
                                    <option value="C">Jawaban Benar adalah C</option>
                                    <option value="D">Jawaban Benar adalah D</option>
                                </select>
                            </div>
                        </div>

                        <hr class="my-4 text-muted opacity-25">

                        <div class="d-flex justify-content-between align-items-center">
                            <a href="soal_admin.php" class="btn btn-outline-secondary rounded-pill fw-bold px-4 py-2 shadow-sm">
                                <i class="bi bi-arrow-left me-1"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-cyan rounded-pill fw-bold px-4 py-2 shadow-sm">
                                <i class="bi bi-save-fill me-1"></i> Simpan Soal
                            </button>
                        </div>

                    </form>
                </div>

            </div>
        </div>
    </div>
</div>
