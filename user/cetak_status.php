<?php
session_start();
include '../auth/koneksi.php';

if (!isset($_SESSION['sesi'])) {
    echo "<script>alert('Silahkan Login Terlebih Dahulu!'); window.location='login.php';</script>";
    exit;
}

$header = "- Cetak Status";
include '../header.php';

$id_user = $_SESSION['sesi'];

$q = mysqli_query($db, "SELECT * FROM pendaftaran WHERE id_user='$id_user' LIMIT 1");
$data = mysqli_fetch_assoc($q);

if (!$data) {
    echo "<script>alert('Kamu belum mengisi formulir pendaftaran!'); window.location='pendaftaran.php';</script>";
    exit;
}

function tanggal_indo($tanggal){
    $bulan = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    $x = explode('-', $tanggal);
    return $x[2].' '.$bulan[(int)$x[1]-1].' '.$x[0];
}

$foto = !empty($data['foto']) ? $data['foto'] : null;
$punyaNim = !empty($data['nim']);

$statusText  = "DALAM PROSES";
$statusClass = "proses";
$statusDesc  = "Status pendaftaran masih dalam tahap seleksi";

if ($data['status'] === "Diterima") {
    $statusText  = "LULUS";
    $statusClass = "lulus";
    $statusDesc  = "Selamat, peserta dinyatakan lulus seleksi";
} elseif ($data['status'] === "Tidak Diterima") {
    $statusText  = "TIDAK LULUS";
    $statusClass = "gagal";
    $statusDesc  = "Peserta belum lulus pada jalur seleksi ini";
}
?>

<style>
body{
    background:#eef3ff;
}

@media print {
    .no-print,
    header,
    footer,
    nav {
        display:none !important;
    }

    body{
        background:white !important;
    }

    .kartu-wrapper{
        margin:0;
        padding:0;
    }

    .kartu-status{
        box-shadow:none !important;
        border:1px solid #ccc;
    }
}

.kartu-wrapper{
    max-width:900px;
    margin:30px auto;
}

.kartu-status{
    background:#fff;
    border-radius:24px;
    overflow:hidden;
    box-shadow:0 15px 40px rgba(0,0,0,.08);
    border:1px solid #e5e7eb;
}

.kartu-header{
    background:linear-gradient(135deg, #1e3c72, #2a5298);
    color:white;
    padding:24px 28px;
}

.kartu-header h3{
    margin:0;
    font-size:28px;
    font-weight:800;
}

.kartu-header p{
    margin:6px 0 0;
    opacity:.95;
}

.kartu-body{
    padding:28px;
}

.identitas-box{
    display:flex;
    gap:24px;
    align-items:flex-start;
    flex-wrap:wrap;
}

.foto-box{
    width:180px;
    text-align:center;
}

.foto-peserta{
    width:160px;
    height:200px;
    object-fit:cover;
    border-radius:18px;
    border:3px solid #dbeafe;
    background:#f8fafc;
}

.foto-kosong{
    width:160px;
    height:200px;
    border-radius:18px;
    border:2px dashed #cbd5e1;
    display:flex;
    align-items:center;
    justify-content:center;
    color:#64748b;
    background:#f8fafc;
    margin:auto;
}

.data-box{
    flex:1;
    min-width:280px;
}

.data-grid{
    display:grid;
    grid-template-columns: 180px 1fr;
    gap:10px 16px;
}

.label{
    font-weight:700;
    color:#475569;
}

.value{
    color:#111827;
    font-weight:500;
}

.id-box{
    margin-top:14px;
    padding:14px 18px;
    border-radius:14px;
    background:#eff6ff;
    border-left:5px solid #2563eb;
    font-weight:800;
    color:#1e3a8a;
    font-size:18px;
}

.status-section{
    margin-top:28px;
}

.status-card{
    border-radius:18px;
    padding:22px;
    text-align:center;
    border:2px solid transparent;
}

.status-card h1{
    margin:0;
    font-size:38px;
    font-weight:900;
    letter-spacing:2px;
}

.status-card p{
    margin:8px 0 0;
    font-size:15px;
    font-weight:500;
}

.status-card.lulus{
    background:#ecfdf3;
    color:#15803d;
    border-color:#86efac;
}

.status-card.gagal{
    background:#fef2f2;
    color:#b91c1c;
    border-color:#fca5a5;
}

.status-card.proses{
    background:#eff6ff;
    color:#1d4ed8;
    border-color:#93c5fd;
}

.footer-kartu{
    margin-top:24px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:15px;
    flex-wrap:wrap;
    border-top:1px solid #e5e7eb;
    padding-top:18px;
    color:#64748b;
    font-size:14px;
}

.btn-area{
    text-align:center;
    margin-top:22px;
}
</style>

<div class="container kartu-wrapper">
    <div class="kartu-status">

        <div class="kartu-header">
            <h3>Kartu Status <?= $punyaNim ? "Mahasiswa" : "Pendaftaran" ?></h3>
            <p>Sistem Penerimaan Mahasiswa Baru - Universitas Sigma Indonesia</p>
        </div>

        <div class="kartu-body">

            <div class="identitas-box">
                <div class="foto-box">
                    <?php if ($foto): ?>
                        <img src="<?= htmlspecialchars($foto) ?>" alt="Foto Peserta" class="foto-peserta">
                    <?php else: ?>
                        <div class="foto-kosong">Belum Upload Foto</div>
                    <?php endif; ?>
                </div>

                <div class="data-box">
                    <div class="data-grid">
                        <div class="label">Nama Lengkap</div>
                        <div class="value"><?= htmlspecialchars($data['nama']) ?></div>

                        <div class="label">NISN</div>
                        <div class="value"><?= htmlspecialchars($data['nisn']) ?></div>

                        <div class="label">Tempat, Tgl Lahir</div>
                        <div class="value">
                            <?= htmlspecialchars($data['tempat_lahir']) ?>, <?= tanggal_indo($data['tanggal_lahir']) ?>
                        </div>

                        <div class="label">Jurusan</div>
                        <div class="value"><?= htmlspecialchars($data['jurusan']) ?></div>

                        <div class="label">Asal Sekolah</div>
                        <div class="value"><?= htmlspecialchars($data['asal_sekolah']) ?></div>

                        <div class="label">Alamat</div>
                        <div class="value"><?= htmlspecialchars($data['alamat']) ?></div>
                    </div>

                    <?php if ($punyaNim): ?>
                        <div class="id-box">
                            NIM : <?= htmlspecialchars($data['nim']) ?>
                        </div>
                    <?php else: ?>
                        <div class="id-box">
                            NO TES : <?= htmlspecialchars($data['no_tes']) ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="status-section">
                <div class="status-card <?= $statusClass ?>">
                    <h1><?= $statusText ?></h1>
                    <p><?= $statusDesc ?></p>
                </div>
            </div>

            <div class="footer-kartu">
                <div>
                    Dicetak pada: <?= tanggal_indo(date('Y-m-d')) ?>
                </div>
                <div>
                    <?= $punyaNim ? "Status Mahasiswa Aktif" : "Status Seleksi Peserta" ?>
                </div>
            </div>

        </div>
    </div>

    <div class="btn-area no-print">
        <button onclick="window.print()" class="btn btn-primary px-4">Cetak Kartu</button>
        <a href="status.php" class="btn btn-secondary px-4">Kembali</a>
    </div>
</div>

<?php include '../footer.php'; ?>