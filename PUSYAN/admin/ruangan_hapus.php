<?php
session_start();
include "../api/koneksi.php";

if (!isset($_SESSION['username']) || $_SESSION['level'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

$id = $_GET['id'];
mysqli_query($koneksi, "DELETE FROM ruangan WHERE id_ruangan='$id'");
header("Location: ruangan.php");
exit;
