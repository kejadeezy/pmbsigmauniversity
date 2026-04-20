<?php
session_start();
$_SESSION['sesi'] = null;

include 'koneksi.php'; // pastikan huruf kecil sesuai nama file

if (isset($_POST['submit'])) {

    $user = mysqli_real_escape_string($db, $_POST['name']);
    $pass = $_POST['pass'];

    // Ambil data user berdasarkan nama saja
    $qry = mysqli_query($db, "SELECT * FROM user WHERE name = '$user'");
    $data_user = mysqli_fetch_assoc($qry);

    if ($data_user) {

        // ✅ 1. Cek password HASH (user baru)
        if (password_verify($pass, $data_user['pass'])) {
            loginSukses($data_user);
            exit;
        }

        // ✅ 2. Cek password lama (belum hash)
        if ($pass === $data_user['pass']) {
            loginSukses($data_user);
            exit;
        }

        // Kalau dua-duanya tidak cocok
        echo "<script>alert('Password salah!'); window.location='login.php';</script>";
        exit;

    } else {
        echo "<script>alert('Nama tidak ditemukan!'); window.location='login.php';</script>";
        exit;
    }
}

// 🔹 Function biar rapi
function loginSukses($data_user){
    $_SESSION['id']   = $data_user['id'];
    $_SESSION['sesi'] = $data_user['id'];
    $_SESSION['type'] = $data_user['type'];
    $_SESSION['nama'] = $data_user['name'];

    if($data_user['type'] == "siswa"){
        header("Location: ../user/index.php");
    } else {
        header("Location: ../admin/dashboard.php");
    }
}
?>
