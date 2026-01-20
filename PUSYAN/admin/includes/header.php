<?php
if (!isset($_SESSION['username']) || $_SESSION['level'] != 'admin') {
    header("Location: ../login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) ? $page_title . ' | ' : '' ?>SIPASKA Admin</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link href="../assets/css/styledashboard.css" rel="stylesheet">
    
    <style>
        .navbar-toggler {
            border: none;
            color: white;
        }
        .navbar-toggler:focus {
            box-shadow: none;
        }
        @media (max-width: 991px) {
            .navbar-nav {
                margin-top: 1rem;
            }
            .navbar-nav .nav-link {
                padding: 0.5rem 0;
            }
        }
        @media (max-width: 767px) {
            .container {
                padding-left: 15px;
                padding-right: 15px;
            }
            .table-responsive {
                font-size: 0.875rem;
            }
            .btn-sm {
                padding: 0.25rem 0.5rem;
                font-size: 0.75rem;
            }
        }
    </style>
</head>
<body>

<!-- ================= NAVBAR ================= -->
<nav class="navbar navbar-expand-lg navbar-sipaska fixed-top">
    <div class="container-fluid">
        <a class="navbar-brand text-white fw-bold" href="dashboard_admin.php">
            <i class="bi bi-building me-2"></i>SIPASKA
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu" aria-controls="navbarMenu" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon text-white">
                <i class="bi bi-list"></i>
            </span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            <ul class="navbar-nav ms-auto me-4">
                <li class="nav-item">
                    <a class="nav-link text-white <?= basename($_SERVER['PHP_SELF']) == 'dashboard_admin.php' ? 'active' : '' ?>" href="dashboard_admin.php">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white <?= basename($_SERVER['PHP_SELF']) == 'ruangan.php' || strpos(basename($_SERVER['PHP_SELF']), 'ruangan') !== false ? 'active' : '' ?>" href="ruangan.php">
                        <i class="bi bi-door-open"></i> Ruangan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white <?= basename($_SERVER['PHP_SELF']) == 'peralatan.php' || strpos(basename($_SERVER['PHP_SELF']), 'peralatan') !== false ? 'active' : '' ?>" href="peralatan.php">
                        <i class="bi bi-tools"></i> Peralatan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white <?= basename($_SERVER['PHP_SELF']) == 'approval.php' || strpos(basename($_SERVER['PHP_SELF']), 'approval') !== false ? 'active' : '' ?>" href="approval.php">
                        <i class="bi bi-check-circle"></i> Approval
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white <?= basename($_SERVER['PHP_SELF']) == 'peminjaman.php' ? 'active' : '' ?>" href="peminjaman.php">
                        <i class="bi bi-clipboard-data"></i> Peminjaman
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white <?= basename($_SERVER['PHP_SELF']) == 'pengembalian.php' || strpos(basename($_SERVER['PHP_SELF']), 'pengembalian') !== false ? 'active' : '' ?>" href="pengembalian.php">
                        <i class="bi bi-arrow-repeat"></i> Pengembalian
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white <?= basename($_SERVER['PHP_SELF']) == 'kalender.php' ? 'active' : '' ?>" href="kalender.php">
                        <i class="bi bi-calendar-event"></i> Kalender
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white <?= basename($_SERVER['PHP_SELF']) == 'scan_qr.php' ? 'active' : '' ?>" href="scan_qr.php">
                        <i class="bi bi-qr-code-scan"></i> Scan QR
                    </a>
                </li>
            </ul>

            <div class="d-flex align-items-center text-white flex-wrap">
                <i class="bi bi-person-circle me-2"></i>
                <span class="me-3"><?= htmlspecialchars($_SESSION['username']); ?></span>
                <a href="../api/logout.php" class="btn btn-light btn-sm" onclick="return confirm('Yakin ingin logout?')">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </div>
        </div>
    </div>
</nav>

<!-- Content wrapper dengan padding untuk fixed navbar -->
<div style="padding-top: 80px; min-height: calc(100vh - 80px);">

