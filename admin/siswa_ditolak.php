<?php
session_start();
include '../auth/koneksi.php';

if (!isset($_SESSION['sesi'])) {
    echo "<script>alert('Silahkan Login Terlebih Dahulu!'); window.location='login.php';</script>";
    exit;
}

$header = "- Siswa Tidak Diterima";
include '../sidebar.php';
?>

<link rel="stylesheet" href="../styles/admin/siswa_ditolak.css">

<div class="dashboard-wrapper py-4">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                
                <div class="hero-card greet-ditolak p-3 mb-3 position-relative overflow-hidden shadow-sm">
                    <div class="circle-ornament ornament-1"></div>
                    <div class="circle-ornament ornament-2"></div>
                    
                    <div class="d-flex align-items-center position-relative z-1">
                        <div class="icon-box-header bg-white text-danger-custom me-3 shadow-sm">
                            <i class="bi bi-person-x-fill fs-3"></i>
                        </div>
                        <div>
                            <span class="badge bg-white text-danger-custom mb-1 px-2 py-1 rounded-pill fw-bold shadow-sm" style="font-size: 0.7rem;">
                                <i class="bi bi-list-check me-1"></i> Data Evaluasi
                            </span>
                            <h5 class="fw-bold text-white mb-0">Siswa Tidak Lulus</h5>
                            <p class="text-white opacity-90 mb-0" style="font-size: 0.8rem;">Daftar peserta yang belum memenuhi kriteria seleksi.</p>
                        </div>
                    </div>
                </div>

                <div class="card main-card border-0 p-3">
                    <div class="table-responsive">
                        <table class="table custom-table align-middle mb-0" id="dataTable">
                            <thead class="text-center">
                                <tr>
                                    <th width="5%">No</th>
                                    <th>NISN</th>
                                    <th class="text-start">Nama Lengkap</th>
                                    <th class="text-start">Asal Sekolah</th>
                                    <th>No Tes</th>
                                    <th>Nilai</th>
                                    <th>Status</th>
                                    <th width="10%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $query = mysqli_query($db, "SELECT * FROM pendaftaran WHERE status='Tidak Diterima' ORDER BY nilai ASC, id DESC");
                                if (mysqli_num_rows($query) > 0) {
                                    $no=1; 
                                    while($data=mysqli_fetch_assoc($query)){
                                ?>
                                <tr>
                                    <td class="text-center fw-bold text-muted" style="font-size: 0.85rem;"><?= $no++; ?></td>
                                    <td class="text-center"><span class="text-dark fw-semibold" style="font-size: 0.85rem;"><?= htmlspecialchars($data['nisn']); ?></span></td>
                                    <td class="text-start fw-bold text-dark" style="font-size: 0.85rem;"><?= htmlspecialchars($data['nama']); ?></td>
                                    <td class="text-start text-muted" style="font-size: 0.8rem;"><?= htmlspecialchars($data['asal_sekolah']); ?></td>
                                    <td class="text-center"><span class="badge bg-light text-dark border px-2 py-1"><?= htmlspecialchars($data['no_tes']); ?></span></td>
                                    <td class="text-center fw-bold text-cyan" style="font-size: 0.85rem;"><?= $data['nilai'] ?? '-' ?></td>
                                    <td class="text-center">
                                        <span class="badge-status-ditolak"><i class="bi bi-x-circle-fill me-1"></i> Tidak Lulus</span>
                                    </td>
                                    <td class="text-center">
                                        <a href="detail.php?id=<?= $data['id']; ?>" class="btn btn-sm btn-outline-danger-custom rounded-pill fw-bold shadow-sm py-1 px-2" style="font-size: 0.75rem;">
                                            <i class="bi bi-eye-fill"></i> Detail
                                        </a>
                                    </td>
                                </tr>
                                <?php }} else { ?>
                                <tr>
                                    <td colspan="8" class="text-center py-4">
                                        <img src="https://cdn-icons-png.flaticon.com/512/7486/7486747.png" alt="Empty" width="40" class="mb-2 opacity-50">
                                        <h6 class="text-muted fw-bold mb-0" style="font-size: 0.85rem;">Belum ada data siswa</h6>
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>