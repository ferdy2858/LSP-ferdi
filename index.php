<?php
include "config/koneksi.php";

$search = isset($_GET['search']) ? trim($_GET['search']) : "";
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 6;
$offset = ($page - 1) * $limit;

$where = "";
if ($search !== "") {
    $safe = mysqli_real_escape_string($koneksi, $search);
    $where = "WHERE judul LIKE '%$safe%' OR deskripsi LIKE '%$safe%'";
}

$totalQuery = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM kegiatan $where");
$totalData = mysqli_fetch_assoc($totalQuery)['total'];
$totalPage = ceil($totalData / $limit);

$data = mysqli_query($koneksi, "SELECT * FROM kegiatan $where ORDER BY tanggal DESC LIMIT $limit OFFSET $offset");
?>
<!DOCTYPE html> 
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>SMKN 1 Dlanggu - Kegiatan</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Source+Serif+4:wght@500;700&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="oxford">

<nav class="navbar navbar-expand-lg oxford-nav">
  <div class="container">
    <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="#">
  <img src="assets/img/logo.png" alt="Logo" style="height:40px;">
  SMKN 1 Dlanggu
</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navmenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navmenu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="kontak.php">Hubungi Kami</a></li>
        <li class="nav-item"><a class="nav-link btn-oxford" href="login.php">Login</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- HERO -->
<section class="container oxford-hero">
  <div class="row align-items-center g-5">
    <div class="col-lg-6">
      <h1 class="oxford-title">Informasi Kegiatan SMKN 1 Dlanggu</h1>
      <p class="oxford-sub">Temukan berita, kegiatan, dan update terbaru yang relevan bagi siswa dan masyarakat.</p>
      <div class="d-flex gap-3">
        <a href="#news" class="btn btn-oxford">Lihat Kegiatan</a>
        <a href="kontak.php" class="btn btn-outline-oxford">Hubungi Kami</a>
      </div>
    </div>
  </div>
</section>

<!-- NEWS / KEGIATAN -->
<section class="container my-5" id="news">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="oxford-section-title">Kegiatan Terbaru</h2>
  </div>

  <div class="row g-4">
    <?php while($row = mysqli_fetch_assoc($data)) : ?>
      <div class="col-md-4">
        <div class="oxford-card">
          <img src="assets/uploads/<?= $row['gambar'] ?>" alt="<?= $row['judul'] ?>">
          <div class="p-3">
            <small class="text-muted"><?= date("d M Y", strtotime($row['tanggal'])) ?></small>
            <h5 class="mt-2"><?= $row['judul'] ?></h5>
            <p><?= $row['deskripsi'] ?></p>
          </div>
        </div>
      </div>
    <?php endwhile; ?>
  </div>

  <nav class="mt-4">
    <ul class="pagination justify-content-center">
      <?php for ($i=1;$i<=$totalPage;$i++): ?>
        <li class="page-item <?= ($i==$page)?'active':'' ?>">
          <a class="page-link" href="?search=<?= urlencode($search) ?>&page=<?= $i ?>"><?= $i ?></a>
        </li>
      <?php endfor; ?>
    </ul>
  </nav>
</section>

<!-- CTA -->
<section class="oxford-cta">
  <div class="container text-center">
    <h2>Ingin tahu lebih banyak?</h2>
    <p>Hubungi kami untuk mendapatkan informasi resmi</p>
    <a href="kontak.php" class="btn btn-light btn-lg">Hubungi Kami</a>
  </div>
</section>

<footer class="oxford-footer">
  <p>© 2026 SMKN 1 Dlanggu | Web Programmer: Sultan Putra F</p>
</footer>

</body>
</html>