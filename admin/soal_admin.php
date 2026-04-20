<?php
session_start();
include '../auth/koneksi.php';

if (!isset($_SESSION['sesi'])) {
    echo "<script>alert('Silahkan Login Terlebih Dahulu!'); window.location='login.php';</script>";
    exit;
}

$header = "- Manajemen Soal";
include '../sidebar.php';

$query = mysqli_query($db, "SELECT * FROM soal ORDER BY id DESC");
?>

<link rel="stylesheet" href="../styles/admin/soal_admin.css">

<div class="dashboard-wrapper py-4">
    <div class="container-fluid px-3 px-lg-5">
        <div class="row justify-content-center">
            <div class="col-12">
                
                <div class="hero-card greet-admin p-3 mb-4 position-relative overflow-hidden shadow-sm">
                    <div class="circle-ornament ornament-1"></div>
                    <div class="circle-ornament ornament-2"></div>
                    
                    <div class="d-flex align-items-center position-relative z-1">
                        <div class="icon-box-header bg-white text-admin-primary me-3 shadow-sm">
                            <i class="bi bi-journal-text fs-3"></i>
                        </div>
                        <div>
                            <span class="badge bg-white text-admin-primary mb-1 px-2 py-1 rounded-pill fw-bold shadow-sm" style="font-size: 0.7rem;">
                                <i class="bi bi-sliders me-1"></i> Panel Evaluasi
                            </span>
                            <h5 class="fw-bold text-white mb-0">Manajemen Bank Soal</h5>
                            <p class="text-white opacity-90 mb-0" style="font-size: 0.8rem;">Kelola dan atur soal seleksi ujian mahasiswa baru.</p>
                        </div>
                    </div>
                </div>

                <div class="card main-card border-0 p-4">
                    
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3 gap-3">
                        <h6 class="fw-bold text-dark mb-0"><i class="bi bi-list-task text-cyan me-2"></i>Daftar Soal Tersedia</h6>
                        <a href="soal_tambah.php" class="btn btn-warning rounded-pill fw-bold shadow-sm px-4 py-2" style="font-size: 0.85rem;">
                            <i class="bi bi-plus-circle-fill me-1"></i> Tambah Soal
                        </a>
                    </div>

                    <div class="table-responsive">
                        <table class="table custom-table align-middle mb-0" id="dataTable">
                            <thead class="text-center">
                                <tr>
                                    <th width="5%">No</th>
                                    <th class="text-start" width="25%">Pertanyaan</th>
                                    <th class="text-start" width="12%">Opsi A</th>
                                    <th class="text-start" width="12%">Opsi B</th>
                                    <th class="text-start" width="12%">Opsi C</th>
                                    <th class="text-start" width="12%">Opsi D</th>
                                    <th width="8%">Kunci</th>
                                    <th width="14%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if (mysqli_num_rows($query) > 0) {
                                    $no = 1;
                                    while ($data = mysqli_fetch_assoc($query)) {
                                ?>
                                    <tr>
                                        <td class="text-center fw-bold text-muted" style="font-size: 0.85rem;"><?= $no++; ?></td>
                                        <td class="text-start text-dark fw-medium" style="font-size: 0.85rem;">
                                            <?= htmlspecialchars($data['pertanyaan']); ?>
                                        </td>
                                        <td class="text-start text-muted" style="font-size: 0.8rem;">A. <?= htmlspecialchars($data['a']); ?></td>
                                        <td class="text-start text-muted" style="font-size: 0.8rem;">B. <?= htmlspecialchars($data['b']); ?></td>
                                        <td class="text-start text-muted" style="font-size: 0.8rem;">C. <?= htmlspecialchars($data['c']); ?></td>
                                        <td class="text-start text-muted" style="font-size: 0.8rem;">D. <?= htmlspecialchars($data['d']); ?></td>
                                        <td class="text-center">
                                            <span class="badge-kunci shadow-sm"><?= htmlspecialchars($data['kunci']); ?></span>
                                        </td>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center gap-1">
                                                <a href="soal_edit.php?id=<?= $data['id']; ?>" class="btn btn-sm btn-outline-cyan rounded-pill fw-bold py-1 px-2" style="font-size: 0.75rem;">
                                                    <i class="bi bi-pencil-square"></i> Edit
                                                </a>
                                                <a href="soal_hapus.php?id=<?= $data['id']; ?>" onclick="return confirm('Yakin ingin menghapus soal ini?')" class="btn btn-sm btn-outline-danger rounded-pill fw-bold py-1 px-2" style="font-size: 0.75rem;">
                                                    <i class="bi bi-trash3-fill"></i> Hapus
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php
                                    }
                                } else {
                                ?>
                                    <tr>
                                        <td colspan="8" class="text-center py-5">
                                            <img src="https://cdn-icons-png.flaticon.com/512/7486/7486747.png" alt="Empty" width="40" class="mb-2 opacity-50">
                                            <h6 class="text-muted fw-bold mb-0" style="font-size: 0.85rem;">Belum ada soal tersedia.</h6>
                                        </td>
                                    </tr>
                                <?php
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>

                </div>

            </div>
        </div>
    </div>
</div>