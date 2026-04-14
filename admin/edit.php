<?php
session_start();
if (!isset($_SESSION['admin'])) { header("Location: ../login.php"); exit; }
include "../config/koneksi.php";

$id=$_GET['id'];
$data=mysqli_query($koneksi,"SELECT * FROM kegiatan WHERE id='$id'");
$row=mysqli_fetch_assoc($data);

if ($_SERVER['REQUEST_METHOD']=='POST') {
  $judul=$_POST['judul']; $tanggal=$_POST['tanggal']; $deskripsi=$_POST['deskripsi'];
  if ($_FILES['gambar']['name']!="") {
    $namaFile=$_FILES['gambar']['name']; $tmp=$_FILES['gambar']['tmp_name'];
    move_uploaded_file($tmp,"../assets/uploads/".$namaFile);
    mysqli_query($koneksi,"UPDATE kegiatan SET judul='$judul', tanggal='$tanggal', deskripsi='$deskripsi', gambar='$namaFile' WHERE id='$id'");
  } else {
    mysqli_query($koneksi,"UPDATE kegiatan SET judul='$judul', tanggal='$tanggal', deskripsi='$deskripsi' WHERE id='$id'");
  }
  header("Location: index.php");
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Edit</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="oxford">
<nav class="navbar oxford-nav"><div class="container"><a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="index.php">
  <img src="../assets/img/logo.png" alt="Logo" style="height:40px;">
  Dashboard Admin
</a></div></nav>
<section class="container my-4">
  <div class="oxford-card p-4">
    <h4>Edit Kegiatan</h4>
    <form method="post" enctype="multipart/form-data">
      <input type="text" name="judul" class="form-control mb-2" value="<?= $row['judul'] ?>" required>
      <input type="date" name="tanggal" class="form-control mb-2" value="<?= $row['tanggal'] ?>" required>
      <textarea name="deskripsi" class="form-control mb-2" required><?= $row['deskripsi'] ?></textarea>
      <input type="file" name="gambar" class="form-control mb-3">
      <button class="btn btn-oxford">Update</button>
    </form>
  </div>
</section>
</body>
</html>