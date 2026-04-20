<?php
session_start();
include '../auth/koneksi.php';

/* CEK LOGIN ADMIN */
if (!isset($_SESSION['sesi']) || $_SESSION['type'] !== 'admin') {
    echo "<script>alert('Akses ditolak!'); window.location='login.php';</script>";
    exit;
}

/* TAMBAH USER */
if (isset($_POST['tambah_user'])) {
    $name = mysqli_real_escape_string($db, $_POST['name']);
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $type = mysqli_real_escape_string($db, $_POST['type']);

    $insert = mysqli_query($db, "
        INSERT INTO user (name, pass, type)
        VALUES ('$name', '$pass', '$type')
    ");

    if ($insert) {
        echo "<script>alert('User berhasil ditambahkan'); window.location='pengguna.php';</script>";
    } else {
        echo "<script>alert('Gagal menambahkan user');</script>";
    }
}

/* DELETE USER */
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];

    mysqli_query($db, "DELETE FROM pendaftaran WHERE id_user='$id'");
    mysqli_query($db, "DELETE FROM user WHERE id='$id'");

    echo "<script>alert('User berhasil dihapus'); window.location='pengguna.php';</script>";
    exit;
}

/* PAGINATION */
$batas = 10;
$halaman = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$mulai = ($halaman - 1) * $batas;

/* SEARCH */
$keyword = $_GET['search'] ?? '';

$where = '';
if ($keyword != '') {
    $safe = mysqli_real_escape_string($db, $keyword);
    $where = "WHERE name LIKE '%$safe%' OR type LIKE '%$safe%'";
}

$totalData = mysqli_fetch_assoc(
    mysqli_query($db, "SELECT COUNT(*) AS total FROM user $where")
)['total'];

$totalHalaman = ceil($totalData / $batas);

$query = mysqli_query($db, "
    SELECT * FROM user
    $where
    ORDER BY id DESC
    LIMIT $mulai, $batas
");

$header = "- Pengguna";
include '../sidebar.php';
?>

<link rel="stylesheet" href="../styles/admin/pengguna.css">

<div class="dashboard-wrapper py-4">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-11">
                
                <div class="hero-card greet-pengguna p-3 mb-4 position-relative overflow-hidden shadow-sm">
                    <div class="circle-ornament ornament-1"></div>
                    <div class="circle-ornament ornament-2"></div>
                    
                    <div class="d-flex align-items-center position-relative z-1">
                        <div class="icon-box-header bg-white text-dark-blue me-3 shadow-sm">
                            <i class="bi bi-people-fill fs-3"></i>
                        </div>
                        <div>
                            <span class="badge bg-white text-dark-blue mb-1 px-2 py-1 rounded-pill fw-bold shadow-sm" style="font-size: 0.7rem;">
                                <i class="bi bi-gear-fill me-1"></i> Administrator
                            </span>
                            <h5 class="fw-bold text-white mb-0">Manajemen Pengguna</h5>
                            <p class="text-white opacity-90 mb-0" style="font-size: 0.8rem;">Kelola akses sistem, tambah admin, atau hapus akun pengguna.</p>
                        </div>
                    </div>
                </div>

                <div class="row g-4">
                    
                    <div class="col-lg-4">
                        <div class="card main-card border-0 p-4 h-100">
                            <div class="d-flex align-items-center mb-4 border-bottom pb-3">
                                <i class="bi bi-person-plus-fill fs-4 text-cyan me-2"></i>
                                <h6 class="fw-bold text-dark mb-0">Tambah Pengguna</h6>
                            </div>
                            
                            <form method="POST">
                                <div class="mb-3">
                                    <label class="form-label text-muted small fw-bold mb-1">Nama Lengkap</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0"><i class="bi bi-person text-muted"></i></span>
                                        <input type="text" name="name" class="form-control border-start-0 ps-0 custom-input" placeholder="Masukkan nama..." required>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label text-muted small fw-bold mb-1">Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0"><i class="bi bi-key text-muted"></i></span>
                                        <input type="password" name="password" class="form-control border-start-0 ps-0 custom-input" placeholder="Masukkan sandi..." required>
                                    </div>
                                </div>
                                <div class="mb-4">
                                    <label class="form-label text-muted small fw-bold mb-1">Role Akun</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0"><i class="bi bi-shield-lock text-muted"></i></span>
                                        <select name="type" class="form-select border-start-0 ps-0 custom-input">
                                            <option value="user">User (Pendaftar)</option>
                                            <option value="admin">Administrator</option>
                                        </select>
                                    </div>
                                </div>
                                <button name="tambah_user" class="btn btn-cyan w-100 rounded-pill fw-bold shadow-sm py-2">
                                    <i class="bi bi-save-fill me-1"></i> Simpan Data
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="col-lg-8">
                        <div class="card main-card border-0 p-4 h-100">
                            
                            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3 gap-3">
                                <h6 class="fw-bold text-dark mb-0"><i class="bi bi-list-columns-reverse text-cyan me-2"></i>Daftar Pengguna</h6>
                                
                                <form class="d-flex gap-2 w-100" style="max-width: 300px;">
                                    <div class="input-group input-group-sm shadow-sm rounded-pill overflow-hidden border">
                                        <input type="text" name="search" class="form-control border-0 bg-white" placeholder="Cari nama / role..." value="<?= htmlspecialchars($keyword) ?>">
                                        <button class="btn btn-cyan border-0 px-3" type="submit"><i class="bi bi-search"></i></button>
                                    </div>
                                </form>
                            </div>

                            <div class="table-responsive">
                                <table class="table custom-table align-middle mb-0">
                                    <thead class="text-center">
                                        <tr>
                                            <th width="8%">No</th>
                                            <th class="text-start">Nama Pengguna</th>
                                            <th>Role</th>
                                            <th width="15%">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if(mysqli_num_rows($query) > 0): $no = $mulai + 1; ?>
                                            <?php while($row = mysqli_fetch_assoc($query)): ?>
                                            <tr>
                                                <td class="text-center fw-bold text-muted" style="font-size: 0.85rem;"><?= $no++ ?></td>
                                                <td class="text-start fw-bold text-dark" style="font-size: 0.9rem;"><?= htmlspecialchars($row['name']) ?></td>
                                                <td class="text-center">
                                                    <span class="badge-role <?= $row['type'] == 'admin' ? 'role-admin' : 'role-user' ?>">
                                                        <i class="bi <?= $row['type'] == 'admin' ? 'bi-shield-fill-check' : 'bi-person-fill' ?> me-1"></i>
                                                        <?= ucfirst($row['type']) ?>
                                                    </span>
                                                </td>
                                                <td class="text-center">
                                                    <a href="?hapus=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger rounded-pill fw-bold py-1 px-2 shadow-sm" style="font-size: 0.75rem;" onclick="return confirm('Apakah Anda yakin ingin menghapus user ini beserta data pendaftarannya?')">
                                                        <i class="bi bi-trash3-fill"></i> Hapus
                                                    </a>
                                                </td>
                                            </tr>
                                            <?php endwhile; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="4" class="text-center py-5">
                                                    <img src="https://cdn-icons-png.flaticon.com/512/7486/7486747.png" alt="Empty" width="40" class="mb-2 opacity-50">
                                                    <h6 class="text-muted fw-bold mb-0" style="font-size: 0.85rem;">Tidak ada pengguna ditemukan</h6>
                                                </td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>

                            <?php if ($totalHalaman > 1): ?>
                            <nav class="mt-4">
                                <ul class="pagination pagination-sm justify-content-center custom-pagination mb-0">
                                    <?php if($halaman > 1): ?>
                                    <li class="page-item">
                                        <a class="page-link" href="?page=<?= $halaman - 1 ?>&search=<?= $keyword ?>"><i class="bi bi-chevron-left"></i></a>
                                    </li>
                                    <?php endif; ?>

                                    <?php for($i = 1; $i <= $totalHalaman; $i++): ?>
                                    <li class="page-item <?= $i == $halaman ? 'active' : '' ?>">
                                        <a class="page-link" href="?page=<?= $i ?>&search=<?= $keyword ?>"><?= $i ?></a>
                                    </li>
                                    <?php endfor; ?>

                                    <?php if($halaman < $totalHalaman): ?>
                                    <li class="page-item">
                                        <a class="page-link" href="?page=<?= $halaman + 1 ?>&search=<?= $keyword ?>"><i class="bi bi-chevron-right"></i></a>
                                    </li>
                                    <?php endif; ?>
                                </ul>
                            </nav>
                            <?php endif; ?>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>  