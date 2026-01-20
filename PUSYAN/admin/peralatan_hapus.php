<?php
session_start();
include "../api/koneksi.php";

if (!isset($_SESSION['username']) || $_SESSION['level'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

mysqli_query($koneksi,"DELETE FROM peralatan WHERE id_peralatan='$_GET[id]'");
header("Location: peralatan.php");
exit;
