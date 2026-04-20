<?php
session_start();
include "../auth/koneksi.php";

if(!isset($_SESSION['sesi'])){
  echo "<script>alert('Silahkan Login Terlebih Dahulu!');window.location='login.php';</script>";
  exit;
}

$id = (int)($_GET['id'] ?? 0);
mysqli_query($db, "DELETE FROM soal WHERE id=$id");
header("Location: soal_admin.php");
exit;
