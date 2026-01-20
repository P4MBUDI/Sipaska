<?php
session_start();
include "../api/koneksi.php";

if (!isset($_SESSION['username']) || $_SESSION['level'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

$id = $_GET['id'];

$p = mysqli_fetch_assoc(
    mysqli_query($koneksi, "SELECT * FROM peminjaman WHERE id_peminjaman='$id'")
);

// update status
mysqli_query($koneksi, "
    UPDATE peminjaman
    SET status='dikembalikan'
    WHERE id_peminjaman='$id'
");

// peralatan
if ($p['jenis'] == 'Peralatan') {
    mysqli_query($koneksi, "
        UPDATE peralatan
        SET jumlah = jumlah + 1
        WHERE nama_peralatan='{$p['nama_item']}'
    ");
}

// ruangan
if ($p['jenis'] == 'Ruangan') {
    mysqli_query($koneksi, "
        UPDATE ruangan
        SET status='Tersedia'
        WHERE nama_ruangan='{$p['nama_item']}'
    ");
}

/* PENTING: REDIRECT */
header("Location: pengembalian.php");
exit;