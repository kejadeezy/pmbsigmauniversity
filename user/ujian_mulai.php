<?php
session_start();
include "../auth/koneksi.php";

if (!isset($_SESSION['uji_no_tes'])) {
    header("Location: ujian_login.php");
    exit;
}

$noTes = mysqli_real_escape_string($db, $_SESSION['uji_no_tes']);
$nama  = $_SESSION['uji_nama'] ?? "Peserta";
$durasiDetik = 180;

/* ===================== CEK SUDAH UJIAN ===================== */
$cekDone = mysqli_query($db, "SELECT id FROM ujian_jawaban WHERE no_tes='$noTes' LIMIT 1");
if (mysqli_num_rows($cekDone) > 0) {
    header("Location: ujian_selesai.php");
    exit;
}

/* ===================== SESI UJIAN ===================== */
$cekSesi = mysqli_query($db, "SELECT * FROM ujian_sesi WHERE no_tes='$noTes' LIMIT 1");
$sesi = mysqli_fetch_assoc($cekSesi);

if (!$sesi) {
    $start = date("Y-m-d H:i:s");
    $end   = date("Y-m-d H:i:s", time() + $durasiDetik);
    mysqli_query($db, "INSERT INTO ujian_sesi (no_tes, start_time, end_time, status) VALUES ('$noTes','$start','$end','berjalan')");
    $sesi = mysqli_fetch_assoc(mysqli_query($db, "SELECT * FROM ujian_sesi WHERE no_tes='$noTes' LIMIT 1"));
}

if ($sesi['status'] === 'selesai') {
    header("Location: ujian_selesai.php");
    exit;
}

$sisaDetik = strtotime($sesi['end_time']) - time();
if ($sisaDetik <= 0) {
    mysqli_query($db, "UPDATE ujian_sesi SET status='selesai' WHERE no_tes='$noTes'");
    header("Location: ujian_selesai.php");
    exit;
}

/* ===================== PAKET SOAL ===================== */
$cekPaket = mysqli_query($db, "SELECT soal_id FROM ujian_paket WHERE no_tes='$noTes'");
if (mysqli_num_rows($cekPaket) < 10) {
    mysqli_query($db, "DELETE FROM ujian_paket WHERE no_tes='$noTes'");
    $rand = mysqli_query($db, "SELECT id FROM soal ORDER BY RAND() LIMIT 10");
    while ($r = mysqli_fetch_assoc($rand)) {
        mysqli_query($db, "INSERT INTO ujian_paket (no_tes, soal_id) VALUES ('$noTes', {$r['id']})");
    }
}

$soalRes = mysqli_query($db, "
    SELECT s.* FROM ujian_paket p
    JOIN soal s ON s.id=p.soal_id
    WHERE p.no_tes='$noTes' ORDER BY p.id ASC
");

$jawRes = mysqli_query($db, "SELECT soal_id, jawaban FROM ujian_jawaban WHERE no_tes='$noTes'");
$jawaban = [];
while ($j = mysqli_fetch_assoc($jawRes)) {
    $jawaban[$j['soal_id']] = $j['jawaban'];
}

/* ===================== SIMPAN ===================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($_POST['jawaban'] ?? [] as $sid => $jaw) {
        if (!in_array($jaw, ['A','B','C','D'])) continue;
        $sid = (int)$sid;

        $cek = mysqli_query($db, "SELECT id FROM ujian_jawaban WHERE no_tes='$noTes' AND soal_id=$sid");
        if (mysqli_num_rows($cek)) {
            mysqli_query($db, "UPDATE ujian_jawaban SET jawaban='$jaw' WHERE no_tes='$noTes' AND soal_id=$sid");
        } else {
            mysqli_query($db, "INSERT INTO ujian_jawaban (no_tes, soal_id, jawaban) VALUES ('$noTes',$sid,'$jaw')");
        }
    }

    mysqli_query($db, "UPDATE ujian_sesi SET status='selesai' WHERE no_tes='$noTes'");
    header("Location: ujian_selesai.php");
    exit;
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>SIGMA SPMB | Ujian Seleksi Online</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link href="/webusk/styles/user/ujian_mulai.css" rel="stylesheet">
</head>

<body>

<div class="container my-4">

    <div class="header-ujian d-flex flex-column flex-md-row align-items-center justify-content-between">
        <div class="d-flex align-items-center mb-3 mb-md-0">
            <div class="header-icon me-3">
                <i class="bi bi-journal-text"></i>
            </div>
            <div>
                <h4 class="mb-1 fw-bold">Ujian Seleksi Online</h4>
                <p class="mb-0 text-white-50 small">Pastikan koneksi internet stabil selama ujian berlangsung.</p>
            </div>
        </div>
        <div class="user-badge text-end">
            <div class="fw-semibold"><i class="bi bi-person-circle me-2"></i><?= htmlspecialchars($nama) ?></div>
            <div class="small opacity-75">No. Tes: <span class="fw-bold"><?= htmlspecialchars($noTes) ?></span></div>
        </div>
    </div>

    <div class="row g-4">
        
        <div class="col-lg-4 order-1 order-lg-2">
            <div class="card card-ujian sticky-box">
                <div class="card-body text-center p-4">
                    <div class="timer-label mb-2"><i class="bi bi-hourglass-split me-1"></i> Sisa Waktu Ujian</div>
                    <div id="timer" class="timer-box mb-4">--:--</div>

                    <div class="alert alert-light-warning text-start small mb-4">
                        <i class="bi bi-info-circle-fill me-2"></i> Jawaban akan tersimpan secara otomatis jika waktu habis.
                    </div>

                    <button form="formUjian" name="selesai" class="btn btn-selesai w-100 d-flex justify-content-center align-items-center">
                        <i class="bi bi-check2-circle me-2 fs-5"></i> Selesai & Kumpulkan
                    </button>
                </div>
            </div>
        </div>

        <div class="col-lg-8 order-2 order-lg-1">
            <div class="card card-ujian">
                <div class="card-body p-4 p-md-5">
                    
                    <form method="post" id="formUjian">
                        <?php $no=1; while ($s = mysqli_fetch_assoc($soalRes)): ?>
                            <?php $sid = $s['id']; ?>
                            <div class="soal-container mb-5">
                                
                                <div class="d-flex mb-3">
                                    <div class="soal-nomor me-3"><?= $no ?></div>
                                    <div class="soal-teks pt-1">
                                        <?= htmlspecialchars($s['pertanyaan']) ?>
                                    </div>
                                </div>

                                <div class="ps-md-5">
                                    <div class="row g-3">
                                        <?php foreach (['A','B','C','D'] as $opt): ?>
                                            <?php $checked = ($jawaban[$sid] ?? '') === $opt ? 'checked' : ''; ?>
                                            <div class="col-12">
                                                <div class="option-wrapper position-relative">
                                                    <input class="form-check-input custom-radio" type="radio"
                                                           name="jawaban[<?= $sid ?>]"
                                                           id="jaw_<?= $sid ?>_<?= $opt ?>"
                                                           value="<?= $opt ?>" <?= $checked ?>>
                                                    <label class="form-check-label w-100 stretched-link ms-3" for="jaw_<?= $sid ?>_<?= $opt ?>">
                                                        <span class="fw-bold text-dark me-2"><?= $opt ?>.</span>
                                                        <?= htmlspecialchars($s[strtolower($opt)]) ?>
                                                    </label>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>

                            </div>
                            <?php if($no < 10): ?><hr class="my-5 border-light-subtle"><?php endif; ?>
                        <?php $no++; endwhile; ?>
                    </form>

                </div>
            </div>
        </div>

    </div>
</div>

<script>
let sisa = <?= (int)$sisaDetik ?>;
function tick() {
    const el = document.getElementById('timer');
    const m = Math.floor(sisa / 60);
    const s = sisa % 60;
    
    el.textContent = String(m).padStart(2,'0') + ':' + String(s).padStart(2,'0');

    // Ubah warna menjadi merah dan berkedip jika sisa waktu <= 1 menit
    if (sisa <= 60) {
        el.classList.add('timer-warning');
    }

    if (sisa <= 0) {
        document.querySelector('[name="selesai"]').click();
        return;
    }
    sisa--;
    setTimeout(tick, 1000);
}
tick();
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>