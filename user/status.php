<?php
session_start();
include '../auth/koneksi.php';

if (!isset($_SESSION['sesi'])) {
    echo "<script>alert('Silahkan Login Terlebih Dahulu!'); window.location='../auth/login.php';</script>";
    exit;
}

$header = "Status Pendaftaran";
include '../header.php';

$id_user = $_SESSION['sesi'];

// Ambil data pendaftaran
$q = mysqli_query($db, "SELECT * FROM pendaftaran WHERE id_user='$id_user' LIMIT 1");
$data = mysqli_fetch_assoc($q);

if (!$data) {
    echo "<script>alert('Kamu belum mengisi formulir pendaftaran!'); window.location='pendaftaran.php';</script>";
    exit;
}

/* ================= LOGIKA UPLOAD FOTO ================= */
if (isset($_POST['upload_foto'])) {
    if (!empty($data['foto'])) {
        echo "<script>alert('Foto sudah dikunci dan tidak dapat diganti.'); window.location='status.php';</script>";
        exit;
    }

    $foto = $_FILES['foto'];
    $namaFile = $foto['name'];
    $ukuranFile = $foto['size'];
    $error = $foto['error'];
    $tmpName = $foto['tmp_name'];

    if ($error === 4) {
        echo "<script>alert('Pilih file foto terlebih dahulu!');</script>";
    } else {
        $ekstensiValid = ['jpg', 'jpeg', 'png'];
        $ekstensiFoto = explode('.', $namaFile);
        $ekstensiFoto = strtolower(end($ekstensiFoto));

        if (!in_array($ekstensiFoto, $ekstensiValid)) {
            echo "<script>alert('Format harus JPG, JPEG, atau PNG!');</script>";
        } elseif ($ukuranFile > 1000000) {
            echo "<script>alert('Ukuran foto terlalu besar (Maks 1MB)!');</script>";
        } else {
            $folder = '../uploads/foto/';
            if (!is_dir($folder)) mkdir($folder, 0777, true);

            $namaFotoBaru = 'maba_' . $id_user . '_' . time() . '.' . $ekstensiFoto;
            $tujuan = $folder . $namaFotoBaru;

            if (move_uploaded_file($tmpName, $tujuan)) {
                mysqli_query($db, "UPDATE pendaftaran SET foto='$tujuan' WHERE id_user='$id_user'");
                echo "<script>alert('Foto Berhasil Diupload!'); window.location='status.php';</script>";
                exit;
            } else {
                echo "<script>alert('Gagal mengupload foto ke server.');</script>";
            }
        }
    }
}

function tanggal_indo($tanggal){
    $bulan = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    $x = explode('-', $tanggal);
    return $x[2].' '.$bulan[(int)$x[1]-1].' '.$x[0];
}

$fotoUrl = !empty($data['foto']) ? $data['foto'] : null;
$punyaNim = !empty($data['nim']);

// Konfigurasi Status
$statusCfg = ['text' => 'PROSES SELEKSI', 'class' => 'status-proses', 'icon' => 'bi-hourglass-split'];
if ($data['status'] === "Diterima") {
    $statusCfg = ['text' => 'LULUS SELEKSI', 'class' => 'status-lulus', 'icon' => 'bi-patch-check-fill'];
} elseif ($data['status'] === "Tidak Diterima") {
    $statusCfg = ['text' => 'TIDAK LULUS', 'class' => 'status-gagal', 'icon' => 'bi-x-circle-fill'];
}
?>

<link href="/webusk/styles/user/status.css" rel="stylesheet">

<div class="status-page-wrapper py-5">
    <div class="container">
        <div class="status-card-main mx-auto shadow-lg border-0">
            
            <div class="status-header p-4 p-md-5 text-white">
                <div class="d-md-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="fw-bold mb-0">Kartu Peserta PMB 2026</h2>
                        <p class="opacity-75 mb-0">Universitas Sigma Indonesia</p>
                    </div>
                    <div class="text-md-end mt-3 mt-md-0">
                        <div class="badge-id">NO REG: #<?= str_pad($data['id'], 4, '0', STR_PAD_LEFT) ?></div>
                    </div>
                </div>
            </div>

            <div class="status-body p-4 p-md-5 bg-white">
                <div class="row g-4">
                    
                    <div class="col-lg-4 text-center">
                        <div class="photo-container mx-auto">
                            <?php if ($fotoUrl): ?>
                                <img src="<?= htmlspecialchars($fotoUrl) ?>" class="img-final shadow">
                                <div class="mt-3 text-success fw-bold small"><i class="bi bi-lock-fill"></i> FOTO TERKUNCI</div>
                            <?php else: ?>
                                <div class="empty-photo mb-3">
                                    <i class="bi bi-person-bounding-box display-1 opacity-25"></i>
                                    <p class="small text-muted mt-2">Belum Ada Foto</p>
                                </div>
                                <form method="post" enctype="multipart/form-data" class="upload-form">
                                    <input type="file" name="foto" class="form-control form-control-sm mb-2" accept="image/*" required>
                                    <button type="submit" name="upload_foto" class="btn btn-cyan-sigma btn-sm w-100">
                                        <i class="bi bi-cloud-arrow-up-fill me-1"></i> Upload Sekarang
                                    </button>
                                    <p class="text-danger mt-2 mb-0" style="font-size: 10px;">*Maks 1MB (JPG/PNG)</p>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="col-lg-8">
                        <div class="info-table">
                            <h5 class="fw-bold border-bottom pb-2 mb-4 text-cyan-sigma">BIODATA PESERTA</h5>
                            
                            <div class="row mb-3">
                                <div class="col-4 fw-bold text-secondary">Nama Lengkap</div>
                                <div class="col-8 border-start ps-3"><?= htmlspecialchars($data['nama']) ?></div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-4 fw-bold text-secondary"><?= $punyaNim ? "NIM" : "No. Tes" ?></div>
                                <div class="col-8 border-start ps-3 fw-bold"><?= htmlspecialchars($punyaNim ? $data['nim'] : $data['no_tes']) ?></div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-4 fw-bold text-secondary">TTL</div>
                                <div class="col-8 border-start ps-3"><?= htmlspecialchars($data['tanggal_lahir']) ?></div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-4 fw-bold text-secondary">Jurusan</div>
                                <div class="col-8 border-start ps-3"><?= htmlspecialchars($data['jurusan']) ?></div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-4 fw-bold text-secondary">Asal Sekolah</div>
                                <div class="col-8 border-start ps-3"><?= htmlspecialchars($data['asal_sekolah']) ?></div>
                            </div>

                            <div class="status-panel mt-4 <?= $statusCfg['class'] ?> p-3 rounded-4 d-flex align-items-center">
                                <i class="bi <?= $statusCfg['icon'] ?> fs-2 me-3"></i>
                                <div>
                                    <div class="small opacity-75 fw-bold">STATUS SELEKSI:</div>
                                    <h4 class="fw-bold mb-0"><?= $statusCfg['text'] ?></h4>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <div class="status-footer p-4 border-top bg-light text-center">
                <a href="index.php" class="btn btn-outline-secondary rounded-pill px-4 me-2">Kembali</a>
                <a href="cetak_status.php" target="_blank" class="btn btn-dark rounded-pill px-4">Cetak Kartu</a>
            </div>
        </div>
    </div>
</div>

<?php include '../footer.php'; ?>