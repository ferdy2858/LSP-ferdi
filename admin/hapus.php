<?php
session_start();
if (!isset($_SESSION['admin'])) { header("Location: ../login.php"); exit; }
include "../config/koneksi.php";

$id = $_GET['id'];
mysqli_query($koneksi, "DELETE FROM kegiatan WHERE id='$id'");
header("Location: index.php");