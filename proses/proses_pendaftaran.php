<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include '../auth/koneksi.php';

// ===============================
// CEK LOGIN
// ===============================
if (!isset($_SESSION['sesi'])) {
    echo "<script>
        alert('Session login hilang, silakan login ulang.');
        window.location='../auth/login.php';
    </script>";
    exit;
}

// ===============================
// CEK FORM SUBMIT
// ===============================
if (!isset($_POST['simpan'])) {
    echo "<script>
        alert('Form tidak dikirim dengan benar.');
        window.location='../auth/pendaftaran.php';
    </script>";
    exit;
}

// ===============================
// AMBIL DATA DARI FORM
// ===============================
$id_user = $_SESSION['sesi'];

$nama     = mysqli_real_escape_string($db, $_POST['nama']);
$jurusan  = mysqli_real_escape_string($db, $_POST['jurusan']);
$nisn     = mysqli_real_escape_string($db, $_POST['nisn']);
$kelamin  = mysqli_real_escape_string($db, $_POST['kelamin']);
$tempat   = mysqli_real_escape_string($db, $_POST['tempat']);
$tanggal  = mysqli_real_escape_string($db, $_POST['tanggal']);
$asal     = mysqli_real_escape_string($db, $_POST['asal']);
$alamat   = mysqli_real_escape_string($db, $_POST['alamat']);

$status = "Masih Seleksi";

// ===============================
// VALIDASI DATA
// ===============================
if ($nama=="" || $jurusan=="" || $nisn=="" || $kelamin=="" || $tempat=="" || $tanggal=="" || $asal=="" || $alamat=="") {
    echo "<script>alert('Semua data wajib diisi!'); window.location='../pendaftaran.php';</script>";
    exit;
}

// ===============================
// CEK SUDAH PERNAH DAFTAR
// ===============================
$cek = mysqli_query($db, "SELECT id FROM pendaftaran WHERE id_user='$id_user' LIMIT 1");
if (mysqli_num_rows($cek) > 0) {
    echo "<script>alert('Kamu sudah pernah mendaftar.'); window.location='../status.php';</script>";
    exit;
}

// ===============================
// GENERATE NOMOR TES SIGMA12345
// ===============================
do {
    $angka  = rand(10000, 99999);
    $no_tes = "SIGMA" . $angka;
    $cekTes = mysqli_query($db, "SELECT id FROM pendaftaran WHERE no_tes='$no_tes' LIMIT 1");
} while (mysqli_num_rows($cekTes) > 0);

// ===============================
// INSERT DATA (ID AUTO INCREMENT)
// ===============================
$sql = "
INSERT INTO pendaftaran (
    id_user,
    nama,
    jurusan,
    nisn,
    jenis_kelamin,
    tempat_lahir,
    tanggal_lahir,
    asal_sekolah,
    alamat,
    status,
    no_tes
) VALUES (
    '$id_user',
    '$nama',
    '$jurusan',
    '$nisn',
    '$kelamin',
    '$tempat',
    '$tanggal',
    '$asal',
    '$alamat',
    '$status',
    '$no_tes'
)
";

$query = mysqli_query($db, $sql);

if (!$query) {

    // Kalau error karena duplicate user
    if (mysqli_errno($db) == 1062) {
        echo "<script>
            alert('Kamu sudah pernah mendaftar!');
            window.location='../status.php';
        </script>";
        exit;
    }

    die("GAGAL INSERT DATA: " . mysqli_error($db));
}

// ===============================
// SIMPAN NOMOR TES KE SESSION
// ===============================
$_SESSION['no_tes'] = $no_tes;

echo "<script>
    alert('Pendaftaran berhasil! Nomor Tes kamu: $no_tes');
    window.location='../user/index.php';
</script>";
exit;
?>
