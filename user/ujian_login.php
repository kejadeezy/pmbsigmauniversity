<?php
session_start();
require_once "../auth/koneksi.php";

if (isset($_SESSION['uji_no_tes'])) {
    header("Location: ujian_mulai.php");
    exit;
}

$err = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $noTes = trim($_POST['no_tes']);

    if ($noTes == "") {
        $err = "Nomor Tes wajib diisi.";
    } else {
        $noTes = mysqli_real_escape_string($db, $noTes);

        $q = mysqli_query($db, "
            SELECT id, nama, no_tes 
            FROM pendaftaran 
            WHERE no_tes='$noTes'
            LIMIT 1
        ");

        if (mysqli_num_rows($q) == 0) {
            $err = "Nomor Tes tidak ditemukan.";
        } else {
            $data = mysqli_fetch_assoc($q);

            $cekUjian = mysqli_query($db, "
                SELECT id 
                FROM ujian_jawaban 
                WHERE no_tes='$noTes'
                LIMIT 1
            ");

            if (mysqli_num_rows($cekUjian) > 0) {
                $err = "Ujian sudah dikerjakan dan tidak bisa diulang.";
            } else {
                $_SESSION['uji_id']     = $data['id'];
                $_SESSION['uji_no_tes'] = $data['no_tes'];
                $_SESSION['uji_nama']   = $data['nama'];

                header("Location: ujian_mulai.php");
                exit;
            }
        }
    }
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>SIGMA SPMB | Login Ujian</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link href="/webusk/styles/user/ujian_login.css" rel="stylesheet">
</head>

<body>

<div class="login-wrapper">
    <div class="login-card">
        
        <div class="text-center mb-3">
            <div class="icon-circle mx-auto">
                <i class="bi bi-laptop text-white"></i>
            </div>
        </div>

        <h3 class="login-title">Login Ujian Seleksi</h3>
        <p class="login-subtitle">Masukkan Nomer Tes Anda untuk memulai ujian seleksi.</p>

        <?php if ($err): ?>
            <div class="alert alert-danger d-flex align-items-center mb-4" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <div><?= htmlspecialchars($err) ?></div>
            </div>
        <?php endif; ?>

        <form method="post">
            <div class="mb-4">
                <label for="noTesInput" class="form-label custom-label">Nomer Tes Anda: </label>
                <div class="input-group custom-input-group">
                    <span class="input-group-text bg-white border-end-0 text-muted">
                        <i class="bi bi-person-vcard fs-5"></i>
                    </span>
                    <input type="text" name="no_tes" id="noTesInput" class="form-control border-start-0 ps-0" placeholder="Contoh: SIGMA12345" required autocomplete="off">
                </div>
            </div>

            <button type="submit" class="btn-sigma w-100 d-flex justify-content-center align-items-center">
                Mulai Ujian <i class="bi bi-chevron-right ms-2"></i>
            </button>
        </form>

        <div class="text-center mt-4">
            <a href="index.php" class="back-link">
                &larr; Kembali ke Beranda
            </a>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>