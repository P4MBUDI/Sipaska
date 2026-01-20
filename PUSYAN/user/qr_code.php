<?php
session_start();
include "../api/koneksi.php";

if (!isset($_SESSION['username']) || $_SESSION['level'] != 'mahasiswa') {
    header("Location: ../login.php");
    exit;
}

$id_peminjaman = $_GET['id'] ?? 0;
$username = $_SESSION['username'];

// Ambil data peminjaman
$query = mysqli_query($koneksi, "
    SELECT * FROM peminjaman 
    WHERE id_peminjaman='$id_peminjaman' 
    AND username='$username'
");

if (mysqli_num_rows($query) == 0) {
    header("Location: detail_peminjaman.php");
    exit;
}

$data = mysqli_fetch_assoc($query);

// Hanya tampilkan QR jika status Disetujui (belum di-scan)
if ($data['status'] != 'Disetujui') {
    if ($data['status'] == 'Dipinjam') {
        // Jika sudah di-scan, redirect dengan pesan
        header("Location: detail_peminjaman.php?pesan=qr_sudah_discan");
    } else {
        header("Location: detail_peminjaman.php");
    }
    exit;
}

$qrData = "PINJAM:" . $data['id_peminjaman'];
$page_title = "QR Code Peminjaman";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?> | SIPASKA</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    
    <style>
        body {
            background: linear-gradient(135deg, #1A2A80 0%, #3B38A0 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .qr-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            padding: 40px;
            max-width: 500px;
            width: 100%;
            text-align: center;
        }
        .qr-code-box {
            background: white;
            padding: 30px;
            border-radius: 15px;
            border: 3px solid #1A2A80;
            margin: 30px 0;
            display: inline-block;
        }
        .qr-code-box img {
            max-width: 100%;
            height: auto;
        }
        .info-box {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-top: 20px;
            text-align: left;
        }
        .info-box strong {
            color: #1A2A80;
        }
    </style>
</head>
<body>

<div class="qr-card">
    <h2 class="mb-4">
        <i class="bi bi-qr-code"></i> QR Code Peminjaman
    </h2>
    
    <p class="text-muted mb-4">
        Tunjukkan QR Code ini ke admin saat mengambil barang
    </p>
    
    <!-- QR CODE -->
    <div class="qr-code-box">
        <img src="https://api.qrserver.com/v1/create-qr-code/?size=400x400&data=<?= urlencode($qrData) ?>&margin=2" 
             alt="QR Code Peminjaman">
    </div>
    
    <!-- INFO PEMINJAMAN -->
    <div class="info-box">
        <h5 class="mb-3"><i class="bi bi-info-circle"></i> Informasi Peminjaman</h5>
        <div class="row">
            <div class="col-6 mb-2">
                <strong>ID:</strong><br>
                <span class="badge bg-secondary">#<?= $data['id_peminjaman'] ?></span>
            </div>
            <div class="col-6 mb-2">
                <strong>Status:</strong><br>
                <span class="badge bg-<?= strtolower($data['status']) == 'dipinjam' ? 'success' : 'warning' ?>">
                    <?= $data['status'] ?>
                </span>
            </div>
            <div class="col-12 mb-2">
                <strong>Jenis:</strong><br>
                <?= htmlspecialchars($data['jenis']) ?>
            </div>
            <div class="col-12 mb-2">
                <strong>Nama Item:</strong><br>
                <?= htmlspecialchars($data['nama_item']) ?>
            </div>
            <div class="col-6 mb-2">
                <strong>Tanggal Pinjam:</strong><br>
                <?= date('d M Y', strtotime($data['tanggal_pinjam'])) ?>
            </div>
            <div class="col-6 mb-2">
                <strong>Tanggal Kembali:</strong><br>
                <?= date('d M Y', strtotime($data['tanggal_kembali'])) ?>
            </div>
        </div>
    </div>
    
    <!-- TOMBOL -->
    <div class="mt-4">
        <a href="detail_peminjaman.php" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
        <button onclick="window.print()" class="btn btn-primary-sipaska">
            <i class="bi bi-printer"></i> Print QR Code
        </button>
    </div>
    
    <div class="mt-3">
        <small class="text-muted">
            <i class="bi bi-shield-check"></i> QR Code ini hanya berlaku untuk peminjaman ini
        </small>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

