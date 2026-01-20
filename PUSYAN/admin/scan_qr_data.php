<?php
session_start();
include "../api/koneksi.php";

// Cek session admin
if (!isset($_SESSION['username']) || $_SESSION['level'] != 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

header('Content-Type: application/json');

$id_peminjaman = $_GET['id'] ?? 0;

if (!$id_peminjaman) {
    echo json_encode(['success' => false, 'message' => 'ID peminjaman tidak valid']);
    exit;
}

// Ambil data peminjaman
$query = mysqli_query($koneksi, "SELECT * FROM peminjaman WHERE id_peminjaman='$id_peminjaman'");

if (mysqli_num_rows($query) == 0) {
    echo json_encode(['success' => false, 'message' => 'Data peminjaman tidak ditemukan']);
    exit;
}

$data = mysqli_fetch_assoc($query);

// Format tanggal
$data['tanggal_pinjam'] = date('d M Y', strtotime($data['tanggal_pinjam']));
$data['tanggal_kembali'] = date('d M Y', strtotime($data['tanggal_kembali']));

echo json_encode([
    'success' => true,
    'data' => $data
]);
?>

