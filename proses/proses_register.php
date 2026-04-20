<?php
include '../auth/koneksi.php';

if(isset($_POST['submit'])){

    $nama = mysqli_real_escape_string($db, $_POST['nama']);
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $type = "siswa";

    // Cek username sudah ada atau belum
    $cek = mysqli_query($db, "SELECT id FROM user WHERE name='$nama'");
    if(mysqli_num_rows($cek) > 0){
        echo "<script>alert('Nama sudah terdaftar!')</script>";
        echo "<meta http-equiv='refresh' content='0; url=../user/register.php'>";
        exit;
    }

    // Insert TANPA kolom id
    $query = mysqli_query($db, "INSERT INTO user (name, pass, type) VALUES ('$nama','$pass','$type')");

    if($query){
        echo "<script>alert('Registrasi berhasil, silakan login')</script>";
        echo "<meta http-equiv='refresh' content='0; url=../auth/login.php'>";
    } else {
        echo "<script>alert('Register gagal: ".mysqli_error($db)."')</script>";
        echo "<meta http-equiv='refresh' content='0; url=../auth/register.php'>";
    }
}
?>
