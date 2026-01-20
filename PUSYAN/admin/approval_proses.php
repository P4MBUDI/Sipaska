<?php
session_start();
include "../api/koneksi.php";

if (!isset($_SESSION['username']) || $_SESSION['level'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

$id   = $_GET['id'];
$aksi = $_GET['aksi'];

// ambil data peminjaman
$peminjaman = mysqli_fetch_assoc(
    mysqli_query($koneksi, "SELECT * FROM peminjaman WHERE id_peminjaman='$id'")
);

if ($aksi == 'setuju') {

    // 1. ubah status peminjaman menjadi Disetujui
    // Catatan: Status ruangan/peralatan akan diubah saat QR code di-scan (user mengambil)
    mysqli_query(
        $koneksi,
        "UPDATE peminjaman SET status='Disetujui' WHERE id_peminjaman='$id'"
    );

    // Tidak perlu mengubah status ruangan/peralatan di sini
    // Karena perubahan akan dilakukan saat QR code di-scan sebagai bukti pengambilan

} elseif ($aksi == 'tolak') {

    // kalau ditolak, cukup ubah status
    mysqli_query(
        $koneksi,
        "UPDATE peminjaman SET status='Ditolak' WHERE id_peminjaman='$id'"
    );
}

header("Location: approval.php");
exit;