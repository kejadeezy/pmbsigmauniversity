<?php
session_start();
include '../auth/koneksi.php';

if (!isset($_SESSION['sesi'])) {
    echo "<script>alert('Silahkan Login Terlebih Dahulu!'); window.location='../auth/login.php';</script>";
    exit;
}

$id_user = $_SESSION['sesi'];

$q = mysqli_query($db, "SELECT * FROM pendaftaran WHERE id_user='$id_user' LIMIT 1");
$data = mysqli_fetch_assoc($q);

if (!$data || $data['status'] != 'Diterima') {
    echo "<script>alert('Kamu tidak memiliki akses ke daftar ulang'); window.location='status.php';</script>";
    exit;
}

$nim = $data['nim'] ?? null;

/* =========================
   PROSES DAFTAR ULANG
========================= */
if (isset($_POST['daftar_ulang'])) {
    if (empty($_FILES['dokumen']['name'])) {
        echo "<script>alert('Dokumen wajib diupload!');</script>";
    } elseif (!isset($_POST['setuju'])) {
        echo "<script>alert('Kamu harus menyetujui syarat dan ketentuan!');</script>";
    } elseif (!empty($nim)) {
        echo "<script>alert('Kamu sudah daftar ulang'); window.location='status.php';</script>";
        exit;
    } else {
        $folder = "uploads/daftar_ulang/";
        if (!is_dir($folder)) {
            mkdir($folder, 0777, true);
        }

        $ext = strtolower(pathinfo($_FILES['dokumen']['name'], PATHINFO_EXTENSION));
        $allow = ['jpg', 'jpeg', 'png', 'pdf'];

        if (!in_array($ext, $allow)) {
            echo "<script>alert('Format file harus JPG, PNG, atau PDF');</script>";
        } elseif ($_FILES['dokumen']['size'] > 2 * 1024 * 1024) {
            echo "<script>alert('Ukuran file maksimal 2MB');</script>";
        } else {
            $namaFile = "daful_" . $data['no_tes'] . "_" . time() . "." . $ext;
            $path = $folder . $namaFile;

            if (!move_uploaded_file($_FILES['dokumen']['tmp_name'], $path)) {
                echo "<script>alert('Upload dokumen gagal');</script>";
            } else {
                $tahun = date("Y");
                $mapJurusan = [
                    "Akuntansi" => "01",
                    "Sistem Informasi" => "02",
                    "Ilmu Politik" => "03",
                    "Sastra Inggris" => "04"
                ];

                $kodeJurusan = $mapJurusan[$data['jurusan']] ?? "00";

                $q2 = mysqli_query($db, "
                    SELECT nim FROM pendaftaran
                    WHERE nim LIKE 'SGA$tahun$kodeJurusan%'
                    ORDER BY nim DESC
                    LIMIT 1
                ");
                $last = mysqli_fetch_assoc($q2);
                $urut = $last ? (int)substr($last['nim'], 9) + 1 : 1;

                $nimBaru = "SGA" . $tahun . $kodeJurusan . str_pad($urut, 4, "0", STR_PAD_LEFT);

                $update = mysqli_query($db, "
                    UPDATE pendaftaran 
                    SET 
                        nim='$nimBaru',
                        dokumen_daful='$namaFile'
                    WHERE id='{$data['id']}'
                ");

                if ($update) {
                    echo "<script>
                        alert('Daftar ulang berhasil! NIM kamu: $nimBaru');
                        window.location='status.php';
                    </script>";
                    exit;
                } else {
                    die(mysqli_error($db));
                }
            }
        }
    }
}

$header = "- Daftar Ulang";
include '../header.php';
?>

<link rel="stylesheet" href="../styles/user/daftar_ulang.css?v=<?= time() ?>">

<div class="daful-wrapper py-5">
    <div class="container-fluid px-md-5">
        <div class="form-container-wide mx-auto">
            
            <div class="form-card p-4 p-md-5 position-relative overflow-hidden">
                <div class="form-circle-bg"></div>

                <div class="text-center mb-5 position-relative z-1">
                    <div class="icon-header bg-soft-cyan text-cyan mx-auto mb-3">
                        <i class="bi bi-file-earmark-medical-fill"></i>
                    </div>
                    <h2 class="form-title fw-bold">Daftar Ulang Mahasiswa Baru</h2>
                    <p class="form-subtitle">Konfirmasi kelulusan Anda dengan melengkapi dokumen untuk penerbitan NIM.</p>
                </div>

                <div class="row g-4 position-relative z-1">
                    
                    <div class="col-lg-6">
                        <div class="group-box p-4 rounded-4 h-100">
                            <h6 class="group-title mb-4"><i class="bi bi-person-lines-fill me-2"></i>Data Peserta Lulus</h6>
                            
                            <div class="data-row">
                                <div class="data-label">Nama Lengkap</div>
                                <div class="data-value"><?= htmlspecialchars($data['nama']) ?></div>
                            </div>
                            <div class="data-row">
                                <div class="data-label">NISN</div>
                                <div class="data-value"><?= htmlspecialchars($data['nisn']) ?></div>
                            </div>
                            <div class="data-row">
                                <div class="data-label">Program Studi</div>
                                <div class="data-value fw-bold text-cyan"><?= htmlspecialchars($data['jurusan']) ?></div>
                            </div>
                            <div class="data-row mb-0 border-0 pb-0">
                                <div class="data-label">Asal Sekolah</div>
                                <div class="data-value"><?= htmlspecialchars($data['asal_sekolah']) ?></div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="group-box p-4 rounded-4 h-100">
                            <h6 class="group-title mb-4"><i class="bi bi-cloud-arrow-up-fill me-2"></i>Kelengkapan Berkas</h6>

                            <?php if (empty($nim)): ?>
                            <form method="post" enctype="multipart/form-data">
                                
                                <div class="mb-4">
                                    <label class="form-label">Upload Dokumen (Ijazah/SKL) <span class="text-danger">*</span></label>
                                    <input type="file" name="dokumen" class="form-control file-input" required accept=".jpg,.jpeg,.png,.pdf">
                                    <div class="form-text mt-2"><i class="bi bi-info-circle me-1"></i>Format: JPG, PNG, atau PDF. Max 2MB.</div>
                                </div>

                                <div class="confirmation-box p-3 rounded-3 mb-4 d-flex align-items-center">
                                    <input class="form-check-input me-3" type="checkbox" id="setuju" name="setuju">
                                    <label class="form-check-label small fw-medium" for="setuju">
                                        Saya menyatakan data benar dan menyetujui seluruh persyaratan daftar ulang.
                                    </label>
                                </div>

                                <button type="submit" name="daftar_ulang" id="btnDaftarUlang" class="btn-sigma-submit w-100 py-3 shadow" disabled>
                                    Konfirmasi & Generate NIM <i class="bi bi-arrow-right-circle ms-2"></i>
                                </button>
                            </form>

                            <?php else: ?>
                            <div class="alert alert-success d-flex align-items-center h-100 border-0" role="alert" style="background: rgba(16, 185, 129, 0.1);">
                                <i class="bi bi-check-circle-fill fs-1 text-emerald me-4"></i>
                                <div>
                                    <h5 class="alert-heading fw-bold text-emerald mb-1">Pendaftaran Selesai</h5>
                                    <p class="mb-0 text-dark">NIM Anda adalah <strong><?= htmlspecialchars($nim) ?></strong>.</p>
                                </div>
                            </div>
                            <?php endif; ?>

                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const checkbox = document.getElementById('setuju');
    const button = document.getElementById('btnDaftarUlang');
    if (checkbox && button) {
        checkbox.addEventListener('change', () => {
            button.disabled = !checkbox.checked;
        });
    }
});
</script>

<?php include '../footer.php'; ?>