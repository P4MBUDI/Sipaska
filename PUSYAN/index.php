<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>SIPASKA | Sistem Informasi Peminjaman Sarana Kampus</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root{
            --primary:#1A2A80;
            --secondary:#3B38A0;
            --soft:#B2B0E8;
        }

        body{
            scroll-behavior:smooth;
        }

        /* ================= NAVBAR ================= */
        .navbar{
            background:linear-gradient(135deg,var(--primary),var(--secondary));
        }
        .navbar-brand,
        .navbar .nav-link{
            color:#fff !important;
            font-weight:500;
        }
        .nav-link.active{
            border-bottom:2px solid #fff;
        }

        /* ================= SECTION ================= */
        section{
            padding:100px 0;
        }
        .section-soft{
            background:#f4f6fb;
        }

        /* ================= HERO ================= */
        .hero{
            min-height:100vh;
            display:flex;
            align-items:center;
            background:linear-gradient(135deg,var(--primary),var(--secondary));
            color:white;
        }

        /* ================= CARD ================= */
        .card-feature{
            border:none;
            border-radius:18px;
            box-shadow:0 12px 30px rgba(0,0,0,.08);
            transition:.3s;
            background:#fff;
        }
        .card-feature:hover{
            transform:translateY(-6px);
        }
        .card-icon{
            font-size:2.7rem;
            color:var(--primary);
            margin-bottom:15px;
        }

        /* ================= FOOTER ================= */
        footer{
            background:var(--primary);
            color:white;
            padding:40px 0;
        }
        footer a{
            color:#ddd;
            text-decoration:none;
        }
    </style>
</head>
<body>

<!-- ================= NAVBAR ================= -->
<nav class="navbar navbar-expand-lg fixed-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#home">
            <i class="bi bi-building"></i> SIPASKA
        </a>
        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item"><a class="nav-link active" href="#home">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="#tentang">Tentang</a></li>
                <li class="nav-item"><a class="nav-link" href="#fitur">Fitur</a></li>
                <li class="nav-item"><a class="nav-link" href="#cara">Cara Kerja</a></li>
                <li class="nav-item"><a class="nav-link" href="#manfaat">Manfaat</a></li>
                <li class="nav-item ms-lg-3">
                    <a href="login.php" class="btn btn-light btn-sm">
                        <i class="bi bi-box-arrow-in-right"></i> Login
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- ================= HERO ================= -->
<section class="hero" id="home">
    <div class="container text-center">
        <h1 class="fw-bold display-4">SIPASKA</h1>
        <p class="lead">Sistem Informasi Peminjaman Sarana Kampus</p>
        <a href="login.php" class="btn btn-light btn-lg mt-3">
            Ajukan Peminjaman
        </a>
    </div>
</section>

<!-- ================= TENTANG ================= -->
<section id="tentang">
    <div class="container">
        <div class="row text-center mb-5">
            <h2 class="fw-bold">Tentang Kami</h2>
            <p class="text-muted">Pusat Layanan Kampus</p>
        </div>
        <p class="text-center">
            SIPASKA dikembangkan untuk membantu Pusat Layanan Kampus
            dalam mengelola peminjaman sarana dan prasarana secara digital,
            transparan, dan terintegrasi.
        </p>
    </div>
</section>

<!-- ================= APA ITU ================= -->
<section class="section-soft">
    <div class="container">
        <div class="row text-center mb-4">
            <h2 class="fw-bold">Apa itu SIPASKA?</h2>
        </div>
        <p class="text-center">
            SIPASKA adalah sistem berbasis web yang digunakan untuk
            mengelola peminjaman ruangan dan peralatan kampus oleh civitas akademika
            secara efisien dan terkontrol.
        </p>
    </div>
</section>

<!-- ================= FITUR ================= -->
<section id="fitur">
    <div class="container">
        <div class="row text-center mb-5">
            <h2 class="fw-bold">Fitur Unggulan</h2>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card card-feature p-4 text-center h-100">
                    <div class="card-icon"><i class="bi bi-door-open"></i></div>
                    <h5>Peminjaman Ruangan</h5>
                    <p class="text-muted">Kelola peminjaman ruang kampus secara online.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-feature p-4 text-center h-100">
                    <div class="card-icon"><i class="bi bi-tools"></i></div>
                    <h5>Peminjaman Peralatan</h5>
                    <p class="text-muted">Peminjaman alat tercatat dan terkontrol.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-feature p-4 text-center h-100">
                    <div class="card-icon"><i class="bi bi-calendar-check"></i></div>
                    <h5>Kalender Real-Time</h5>
                    <p class="text-muted">Cek ketersediaan sarana secara langsung.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ================= CARA KERJA ================= -->
<section id="cara" class="section-soft">
    <div class="container">
        <div class="row text-center mb-5">
            <h2 class="fw-bold">Cara Kerja SIPASKA</h2>
        </div>

        <div class="row g-4 justify-content-center">

            <div class="col-md-6 col-lg-3">
                <div class="card card-feature p-4 text-center h-100">
                    <div class="card-icon"><i class="bi bi-box-arrow-in-right"></i></div>
                    <h5>Login</h5>
                    <p class="text-muted">
                        Pengguna login ke SIPASKA menggunakan akun terdaftar.
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card card-feature p-4 text-center h-100">
                    <div class="card-icon"><i class="bi bi-search"></i></div>
                    <h5>Pilih Sarana</h5>
                    <p class="text-muted">
                        Pilih ruangan atau peralatan sesuai kebutuhan.
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card card-feature p-4 text-center h-100">
                    <div class="card-icon"><i class="bi bi-send-check"></i></div>
                    <h5>Ajukan</h5>
                    <p class="text-muted">
                        Ajukan peminjaman melalui formulir online.
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card card-feature p-4 text-center h-100">
                    <div class="card-icon"><i class="bi bi-shield-check"></i></div>
                    <h5>Disetujui</h5>
                    <p class="text-muted">
                        Admin memverifikasi dan menyetujui permohonan.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ================= MANFAAT ================= -->
<section id="manfaat">
    <div class="container text-center">
        <h2 class="fw-bold mb-4">Manfaat SIPASKA</h2>
        <p>✔ Efisien & Paperless</p>
        <p>✔ Transparan & Terintegrasi</p>
        <p>✔ Mudah Digunakan</p>
    </div>
</section>

<!-- ================= FOOTER ================= -->
<footer>
    <div class="container text-center">
        <h5>SIPASKA</h5>
        <p>Pusat Layanan Kampus</p>
        <p>
            <i class="bi bi-envelope"></i> plk@kampus.ac.id <br>
            <i class="bi bi-telephone"></i> (021) 123-4567
        </p>
        <small>&copy; <?= date('Y') ?> SIPASKA</small>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- ================= NAVBAR ACTIVE ================= -->
<script>
const sections = document.querySelectorAll("section");
const navLinks = document.querySelectorAll(".nav-link");

window.addEventListener("scroll", () => {
    let current = "";
    sections.forEach(section => {
        const sectionTop = section.offsetTop - 120;
        if (scrollY >= sectionTop) {
            current = section.getAttribute("id");
        }
    });

    navLinks.forEach(link => {
        link.classList.remove("active");
        if (link.getAttribute("href") === "#" + current) {
            link.classList.add("active");
        }
    });
});
</script>

</body>
</html>
