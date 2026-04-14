<?php
session_start();
if (!isset($_SESSION['admin'])) { header("Location: ../login.php"); exit; }
include "../config/koneksi.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $judul = $_POST['judul'];
  $tanggal = $_POST['tanggal'];
  $deskripsi = $_POST['deskripsi'];

  $namaFile = $_FILES['gambar']['name'];
  $tmp = $_FILES['gambar']['tmp_name'];
  $upload = "../assets/uploads/" . $namaFile;
  move_uploaded_file($tmp, $upload);

  mysqli_query($koneksi, "INSERT INTO kegiatan VALUES ('','$judul','$tanggal','$deskripsi','$namaFile')");
  header("Location: index.php");
}
?>
<!DOCTYPE html>
<html>
<head><title>Tambah</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="container my-4">
<h3>Tambah Kegiatan</h3>
<form method="post" enctype="multipart/form-data">
  <input type="text" name="judul" class="form-control mb-2" placeholder="Judul" required>
  <input type="date" name="tanggal" class="form-control mb-2" required>
  <textarea name="deskripsi" class="form-control mb-2" placeholder="Deskripsi" required></textarea>
  <input type="file" name="gambar" class="form-control mb-3" required>
  <button class="btn btn-purple">Simpan</button>
</form>
</body>
</html>