<?php
session_start();
include '../auth/koneksi.php';

if (!isset($_SESSION['sesi'])) {
    echo "<script>alert('Silahkan Login Terlebih Dahulu!'); window.location='login.php';</script>";
    exit;
}

$header = "- Detail Siswa";
include '../header.php';

$id = $_GET['id'] ?? null;
$query = mysqli_query($db, "SELECT * FROM pendaftaran WHERE id='$id'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "<div class='container py-5 text-center text-white'>
            <div class='hero-card p-5 text-center' style='background: rgba(255,255,255,0.2); backdrop-filter: blur(10px);'>
                <h4 class='fw-bold'>Data tidak ditemukan</h4>
                <a href='dashboard.php' class='btn btn-light mt-3 rounded-pill fw-bold'>Kembali ke Dashboard</a>
            </div>
          </div>";
    include '../footer.php';
    exit;
}

/* FORMAT TANGGAL */
function tanggal_indo($tanggal){
    $bulan = ['Januari','Februari','Maret','April','Mei','Juni','Juli',
              'Agustus','September','Oktober','November','Desember'];
    $split = explode('-', $tanggal);
    return $split[2].' '.$bulan[(int)$split[1]-1].' '.$split[0];
}

/* NORMALISASI STATUS */
$raw = strtolower(trim($data['status']));
$statusLabel = 'Masih Seleksi';
$statusClass = 'status-seleksi';
$statusIcon  = 'bi-hourglass-split';

if (in_array($raw, ['diterima','lulus'])) {
    $statusLabel = 'Lulus';
    $statusClass = 'status-lulus';
    $statusIcon  = 'bi-check-circle-fill';
} elseif (in_array($raw, ['tidak diterima','tidak lulus'])) {
    $statusLabel = 'Tidak Lulus';
    $statusClass = 'status-tidak-lulus';
    $statusIcon  = 'bi-x-circle-fill';
}

/* FILE PATH */
$foto = $data['foto'] ?? null;
if ($foto && file_exists($foto)) {
    $fotoPath = $foto;
} elseif ($foto && file_exists("uploads/foto/$foto")) {
    $fotoPath = "uploads/foto/$foto";
} else {
    $fotoPath = null;
}

$dokumen = $data['dokumen_daful'] ?? null;
$dokumenPath = $dokumen && file_exists("uploads/daftar_ulang/$dokumen")
    ? "uploads/daftar_ulang/$dokumen"
    : null;

$dokumenExt = $dokumenPath
    ? strtolower(pathinfo($dokumenPath, PATHINFO_EXTENSION))
    : null;
?>

<link rel="stylesheet" href="../styles/admin/detail.css">

<div class="dashboard-wrapper py-4">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                
                <div class="hero-card greet-detail p-3 mb-3 position-relative overflow-hidden shadow-sm">
                    <div class="circle-ornament ornament-1"></div>
                    <div class="circle-ornament ornament-2"></div>
                    
                    <div class="d-flex justify-content-between align-items-center position-relative z-1">
                        <div class="d-flex align-items-center">
                            <div class="icon-box-header bg-white text-dark-blue me-3 shadow-sm">
                                <i class="bi bi-person-vcard fs-3"></i>
                            </div>
                            <div>
                                <span class="badge bg-white text-dark-blue mb-1 px-2 py-1 rounded-pill fw-bold shadow-sm" style="font-size: 0.7rem;">
                                    <i class="bi bi-info-circle me-1"></i> Informasi Lengkap
                                </span>
                                <h5 class="fw-bold text-white mb-0">Detail Data Siswa</h5>
                                <p class="text-white opacity-90 mb-0" style="font-size: 0.8rem;">Tinjau biodata, dokumen, dan kelola status kelulusan peserta.</p>
                            </div>
                        </div>
                        <a href="javascript:history.back()" class="btn btn-light btn-sm rounded-pill fw-bold d-none d-md-block px-3">
                            <i class="bi bi-arrow-left me-1"></i> Kembali
                        </a>
                    </div>
                </div>

                <div class="card main-card border-0 p-4 mb-4">
                    <div class="row g-4">
                        
                        <div class="col-md-4 text-center">
                            <div class="photo-box p-3">
                                <?php if($fotoPath): ?>
                                    <img src="<?= $fotoPath ?>" class="img-fluid rounded shadow-sm">
                                    <div class="badge bg-light text-dark border mt-3 px-3 py-1 rounded-pill"><i class="bi bi-camera me-1"></i> Foto Pendaftaran</div>
                                <?php else: ?>
                                    <div class="empty-photo d-flex flex-column justify-content-center align-items-center rounded bg-light border-dashed">
                                        <i class="bi bi-person-bounding-box display-4 text-muted mb-2 opacity-50"></i>
                                        <span class="text-muted small">Foto belum tersedia</span>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="status-box <?= $statusClass ?> mt-3 shadow-sm">
                                <i class="bi <?= $statusIcon ?> me-2 fs-5"></i>
                                <span><?= $statusLabel ?></span>
                            </div>
                            
                            <?php if($data['nilai'] !== null): ?>
                            <div class="nilai-box bg-light border rounded mt-3 p-3">
                                <h6 class="text-muted small fw-bold mb-1">Nilai Ujian</h6>
                                <h3 class="text-cyan fw-bold mb-0"><?= htmlspecialchars($data['nilai']) ?></h3>
                            </div>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-8">
                            <h6 class="fw-bold text-dark border-bottom pb-2 mb-3"><i class="bi bi-person-lines-fill me-2 text-cyan"></i>Biodata Peserta</h6>
                            
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="info-label">Nama Lengkap</div>
                                    <div class="info-value"><?= htmlspecialchars($data['nama']) ?></div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-label">NISN</div>
                                    <div class="info-value"><?= htmlspecialchars($data['nisn']) ?></div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-label">Jenis Kelamin</div>
                                    <div class="info-value"><?= htmlspecialchars($data['jenis_kelamin']) ?></div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-label">Tempat / Tanggal Lahir</div>
                                    <div class="info-value">
                                        <?= htmlspecialchars($data['tempat_lahir']) ?>, <?= tanggal_indo($data['tanggal_lahir']) ?>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-label">Jurusan Diminati</div>
                                    <div class="info-value text-cyan"><?= htmlspecialchars($data['jurusan']) ?></div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-label">Asal Sekolah</div>
                                    <div class="info-value"><?= htmlspecialchars($data['asal_sekolah']) ?></div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-label">Alamat Lengkap</div>
                                    <div class="info-value"><?= htmlspecialchars($data['alamat']) ?></div>
                                </div>
                            </div>

                            <?php if($dokumenPath): ?>
                            <h6 class="fw-bold text-dark border-bottom pb-2 mt-4 mb-3"><i class="bi bi-file-earmark-text-fill me-2 text-cyan"></i>Dokumen Daftar Ulang</h6>
                            <div class="file-box shadow-sm d-flex flex-column align-items-center justify-content-center p-3">
                                <?php if(in_array($dokumenExt, ['jpg','jpeg','png'])): ?>
                                    <img src="<?= $dokumenPath ?>" class="img-fluid mb-3 rounded" style="max-height:200px;">
                                <?php elseif($dokumenExt === 'pdf'): ?>
                                    <iframe src="<?= $dokumenPath ?>" width="100%" height="250" class="rounded border mb-3"></iframe>
                                <?php endif; ?>
                                
                                <a href="<?= $dokumenPath ?>" target="_blank" class="btn btn-outline-cyan rounded-pill fw-bold btn-sm px-4">
                                    <i class="bi bi-download me-1"></i> Unduh Dokumen
                                </a>
                            </div>
                            <?php endif; ?>

                        </div>
                    </div>
                </div>

                <div class="card border-0 p-3 shadow-sm rounded-4" style="background: rgba(255,255,255,0.9); backdrop-filter: blur(10px);">
                    <div class="d-flex flex-wrap justify-content-center gap-2">
                        <button onclick="window.print()" class="btn btn-secondary rounded-pill fw-bold px-4 shadow-sm">
                            <i class="bi bi-printer-fill me-1"></i> Cetak
                        </button>
                        <a href="proses/proses_diterima.php?id=<?= $data['id'] ?>" class="btn btn-success rounded-pill fw-bold px-4 shadow-sm">
                            <i class="bi bi-check-circle-fill me-1"></i> Tandai Lulus
                        </a>
                        <a href="proses/proses_ditolak.php?id=<?= $data['id'] ?>" class="btn btn-danger rounded-pill fw-bold px-4 shadow-sm">
                            <i class="bi bi-x-circle-fill me-1"></i> Tandai Tidak Lulus
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<?php include '../footer.php'; ?>