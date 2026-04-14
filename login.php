<?php
session_start();
if (isset($_SESSION['admin'])) {
  header("Location: admin/index.php");
  exit;
}

$error = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $user = $_POST['username'];
  $pass = $_POST['password'];

  if ($user == "admin" && $pass == "Dlanggu") {
    $_SESSION['admin'] = true;
    header("Location: admin/index.php");
    exit;
  } else {
    $error = "Username / Password salah!";
  }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login Admin</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="oxford d-flex align-items-center justify-content-center" style="min-height:100vh;">

<div class="oxford-card p-4" style="width:380px;">
  <div class="text-center mb-2">
 <img src="assets/img/khusus login logo.jpeg" alt="Logo" class="logo-login-zoomout">
  <h4 class="mt-2">Login Admin</h4>
</div>
  <?php if($error): ?>
    <div class="alert alert-danger"><?= $error ?></div>
  <?php endif; ?>
  <form method="post">
    <input type="text" name="username" class="form-control mb-2" placeholder="Username" required>
    <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
    <button class="btn btn-oxford w-100">Login</button>
  </form>
</div>

</body>
</html>