<?php
session_start();
if (!isset($_SESSION['admin'])) { header("Location: ../login.php"); exit; }
include "../config/koneksi.php";
$data = mysqli_query($koneksi, "SELECT * FROM kegiatan ORDER BY tanggal DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="oxford">

<nav class="navbar oxford-nav">
  <div class="container">
    <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="../index.php">
  <img src="../assets/img/logo.png" alt="Logo" style="height:40px;">
  SMKN 1 Dlanggu
</a>
    <a href="../logout.php" class="btn btn-danger">Logout</a>
  </div>
</nav>

<section class="container my-4">
  <h2 class="oxford-section-title">Dashboard Admin</h2>
  <p class="text-muted">Kelola data kegiatan sekolah</p>
  <a href="tambah.php" class="btn btn-oxford my-3">+ Tambah Kegiatan</a>

  <div class="oxford-card p-3">
    <table class="table table-striped align-middle">
      <thead>
        <tr>
          <th>No</th><th>Judul</th><th>Tanggal</th><th>Gambar</th><th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php $no=1; while($row=mysqli_fetch_assoc($data)): ?>
        <tr>
          <td><?= $no++ ?></td>
          <td><?= $row['judul'] ?></td>
          <td><?= $row['tanggal'] ?></td>
          <td><img src="../assets/uploads/<?= $row['gambar'] ?>" width="80" class="rounded"></td>
          <td>
            <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
            <a href="hapus.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus data?')">Hapus</a>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</section>
</body>
</html>