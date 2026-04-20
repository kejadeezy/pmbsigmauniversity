<?php
session_start();
include "../auth/koneksi.php";

if (!isset($_SESSION['uji_no_tes'])) {
  header("Location: ujian_login.php");
  exit;
}

$noTes = mysqli_real_escape_string($db, $_SESSION['uji_no_tes']);
$nama  = $_SESSION['uji_nama'] ?? "Peserta";

/* ===============================
   HITUNG NILAI (INTERNAL SAJA)
   =============================== */
$sql = "SELECT s.id, s.kunci, j.jawaban
        FROM ujian_paket p
        JOIN soal s ON s.id = p.soal_id
        LEFT JOIN ujian_jawaban j 
          ON j.soal_id = s.id AND j.no_tes = '$noTes'
        WHERE p.no_tes='$noTes'
        ORDER BY p.id ASC";
$res = mysqli_query($db, $sql);

$total = 0; 
$benar = 0; 
$salah = 0; 
$kosong = 0;

while ($r = mysqli_fetch_assoc($res)) {
  $total++;
  if ($r['jawaban'] === null || $r['jawaban'] === "") {
    $kosong++;
  } elseif ($r['jawaban'] === $r['kunci']) {
    $benar++;
  } else {
    $salah++;
  }
}

$nilai = ($total > 0) ? round(($benar / $total) * 100) : 0;
$statusBaru = ($nilai >= 70) ? "Diterima" : "Tidak Diterima";

/* ===============================
   SIMPAN KE DATABASE
   =============================== */
mysqli_query($db, "UPDATE ujian_sesi 
                   SET status='selesai' 
                   WHERE no_tes='$noTes'");

mysqli_query($db, "UPDATE pendaftaran 
                   SET status='$statusBaru', nilai=$nilai 
                   WHERE no_tes='$noTes'");
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>SIGMA Hasil Ujian Seleksi</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link href="/webusk/styles/user/ujian_selesai.css" rel="stylesheet">
</head>

<body>

<div class="result-wrapper">
    <div class="container d-flex justify-content-center">
        
        <div class="card result-card col-12 col-md-10 col-lg-8">
            <div class="card-body p-4 p-md-5 text-center">
                
                <?php if ($nilai >= 70): ?>
                    <div class="icon-status icon-lulus mx-auto mb-4">
                        <i class="bi bi-patch-check-fill"></i>
                    </div>
                <?php else: ?>
                    <div class="icon-status icon-gagal mx-auto mb-4">
                        <i class="bi bi-info-circle-fill"></i>
                    </div>
                <?php endif; ?>

                <h3 class="fw-bold text-dark mb-1">Ujian Telah Selesai!</h3>
                <p class="text-muted mb-4">Terima kasih telah berpartisipasi dalam ujian seleksi online.</p>

                <div class="peserta-box d-inline-block text-start mb-4">
                    <div class="d-flex align-items-center mb-2">
                        <i class="bi bi-person-circle fs-4 me-3 text-muted"></i>
                        <div>
                            <div class="small text-muted fw-medium">Nama Peserta</div>
                            <div class="fw-semibold text-dark"><?= htmlspecialchars($nama) ?></div>
                        </div>
                    </div>
                    <hr class="my-2 text-light-subtle">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-upc-scan fs-4 me-3 text-muted"></i>
                        <div>
                            <div class="small text-muted fw-medium">Nomor Tes</div>
                            <div class="fw-semibold text-dark"><?= htmlspecialchars($noTes) ?></div>
                        </div>
                    </div>
                </div>

                <div class="status-box <?= ($nilai >= 70) ? 'box-lulus' : 'box-gagal' ?> mb-5">
                    <?php if ($nilai >= 70): ?>
                        <h5 class="fw-bold text-emerald mb-2">Selamat, Anda Dinyatakan LULUS!</h5>
                        <p class="mb-0 text-dark-emerald small">Berdasarkan hasil evaluasi, Anda berhasil melewati standar nilai yang ditetapkan. Silakan lanjutkan ke tahap Daftar Ulang.</p>
                    <?php else: ?>
                        <h5 class="fw-bold text-danger mb-2">Mohon Maaf, Anda BELUM LULUS</h5>
                        <p class="mb-0 text-dark-danger small">Berdasarkan hasil evaluasi, Anda belum memenuhi standar nilai pada tahap seleksi ini. Tetap semangat dan pantang menyerah!</p>
                    <?php endif; ?>
                </div>

                <div class="d-flex justify-content-center">
                    <?php if ($nilai >= 70): ?>
                        <a href="index.php" class="btn btn-sigma-success rounded-pill px-4 py-2 fw-bold d-flex align-items-center">
                            Proses Daftar Ulang <i class="bi bi-arrow-right-circle ms-2"></i>
                        </a>
                    <?php else: ?>
                        <a href="index.php" class="btn btn-outline-secondary rounded-pill px-4 py-2 fw-bold d-flex align-items-center">
                            <i class="bi bi-house-door me-2"></i> Kembali ke Beranda
                        </a>
                    <?php endif; ?>
                </div>

            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>