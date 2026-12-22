<?php
// menyertakan code dari file koneksi
include "koneksi.php";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ANNSHOT</title>
    <link rel="icon" type="image/png" href="image/profil web.jpeg">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        /* ==================== CSS VARIABLES (LIGHT & DARK THEME) ==================== */
        :root {
            --bg-primary: #ffffff;
            --bg-secondary: #f5f5f5;
            --bg-card: #ffffff;
            --bg-panel: #ffffff;
            --text-primary: #111111;
            --text-body: #222222;
            --text-muted: #555555;
            --border-color: #e2e2e2;
            --btn-bg: #111111;
            --btn-text: #ffffff;
            --btn-hover-bg: #ffffff;
            --btn-hover-text: #111111;
        }

        body.dark-theme {
            --bg-primary: #121212;
            --bg-secondary: #1b1b1b;
            --bg-card: #1e1e1e;
            --bg-panel: #222222;
            --text-primary: #f5f5f5;
            --text-body: #e4e4e4;
            --text-muted: #a8a8a8;
            --border-color: #333333;
            --btn-bg: #f5f5f5;
            --btn-text: #111111;
            --btn-hover-bg: #121212;
            --btn-hover-text: #f5f5f5;
        }

        /* ==================== BASE STYLES ==================== */
        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Montserrat', Arial, sans-serif;
            color: var(--text-body);
            background-color: var(--bg-primary);
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        h1, h2, h3, h4, h5, .navbar-brand {
            font-family: 'Montserrat', Arial, sans-serif;
            font-weight: 800;
            color: var(--text-primary);
            transition: color 0.3s ease;
        }

        p, .card-text {
            color: var(--text-muted);
            transition: color 0.3s ease;
        }

        /* ==================== NAVBAR ==================== */
        .navbar {
            background-color: #0d0d0d;
            border-bottom: 1px solid #222222;
        }

        .navbar-brand {
            color: #ffffff !important;
            font-weight: 800;
            letter-spacing: 3px;
        }

        .navbar .nav-link {
            color: #cccccc;
            font-size: 0.85rem;
            font-weight: 500;
            letter-spacing: 1px;
            padding: 0.5rem 0.9rem;
            transition: color 0.3s ease;
        }

        .navbar .nav-link:hover {
            color: #ffffff;
        }

        /* THEME SWITCHER BUTTON */
        .theme-toggle {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-width: 132px;
            border: 1px solid #555555;
            color: #ffffff;
            background: transparent;
            border-radius: 0;
            padding: 6px 14px;
            font-size: 0.78rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .theme-toggle:hover {
            color: #111111;
            background: #ffffff;
            border-color: #ffffff;
        }

        /* ==================== HERO SECTION ==================== */
        #hero {
            background-color: var(--bg-secondary);
            transition: background-color 0.3s ease;
        }

        .hero-image-wrapper {
            overflow: hidden;
            border: 1px solid var(--border-color);
            background-color: var(--bg-card);
        }

        .hero-image {
            width: 100%;
            height: 300px;
            object-fit: cover;
            display: block;
            filter: grayscale(100%);
            transition: transform 0.5s ease, filter 0.5s ease;
        }

        .hero-image-wrapper:hover .hero-image {
            transform: scale(1.02);
        }

        @media (min-width: 768px) {
            .hero-image {
                height: 380px;
            }
        }

        @media (min-width: 992px) {
            .hero-image {
                height: 440px;
            }
        }

        .hero-label {
            color: var(--text-muted);
            font-size: 0.75rem;
            letter-spacing: 3.5px;
            text-transform: uppercase;
        }

        .hero-title {
            color: var(--text-primary);
            font-weight: 900;
            letter-spacing: -1.5px;
            line-height: 1.05;
        }

        .hero-subtitle {
            color: var(--text-primary);
            font-weight: 700;
            line-height: 1.35;
        }

        /* TANGGAL DAN WAKTU (RAPI & SEJAJAR) */
        .datetime-panel {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            padding: 10px 16px;
            border: 1px solid var(--border-color);
            background-color: var(--bg-panel);
            color: var(--text-body);
            font-size: 0.82rem;
            transition: background-color 0.3s ease, border-color 0.3s ease, color 0.3s ease;
        }

        .datetime-panel i {
            font-size: 1.1rem;
            color: var(--text-primary);
        }

        .datetime-divider {
            width: 1px;
            height: 18px;
            background-color: var(--border-color);
        }

        .datetime-panel strong {
            font-weight: 700;
            font-variant-numeric: tabular-nums;
            color: var(--text-primary);
            letter-spacing: 0.5px;
        }

        /* TOMBOL UTAMA */
        .btn-annshot {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background-color: var(--btn-bg);
            color: var(--btn-text);
            border: 1px solid var(--btn-bg);
            border-radius: 0;
            padding: 13px 28px;
            font-size: 0.8rem;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .btn-annshot:hover {
            background-color: var(--btn-hover-bg);
            color: var(--btn-hover-text);
            border-color: var(--btn-bg);
        }

        /* ==================== SECTIONS & CARDS ==================== */
        .section-label {
            color: var(--text-muted);
            font-size: 0.72rem;
            font-weight: 600;
            letter-spacing: 3px;
            text-transform: uppercase;
        }

        .article-card {
            background-color: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 0;
            box-shadow: none;
            transition: background-color 0.3s ease, border-color 0.3s ease, transform 0.3s ease;
        }

        .article-card:hover {
            transform: translateY(-4px);
        }

        .article-card img {
            height: 220px;
            object-fit: cover;
            filter: grayscale(100%);
            border-radius: 0;
        }

        .article-card .card-title {
            color: var(--text-primary);
        }

        .article-card .card-footer {
            background-color: var(--bg-card);
            border-top: 1px solid var(--border-color);
            color: var(--text-muted);
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 1.5px;
            transition: background-color 0.3s ease, border-color 0.3s ease;
        }

        /* ==================== GALLERY ==================== */
        #gallery {
            background-color: var(--bg-secondary);
            transition: background-color 0.3s ease;
        }

        .gallery-item {
            overflow: hidden;
            border: 1px solid var(--border-color);
        }

        .gallery-image {
            width: 100%;
            height: 240px;
            object-fit: cover;
            display: block;
            filter: grayscale(100%);
            transition: filter 0.4s ease, transform 0.4s ease;
        }

        .gallery-item:hover .gallery-image {
            filter: grayscale(0%);
            transform: scale(1.03);
        }

        /* ==================== ABOUT ME ==================== */
        .about-wrapper {
            max-width: 850px;
            margin: 0 auto;
        }

        .about-avatar {
            width: 190px;
            height: 190px;
            object-fit: cover;
            border: 2px solid var(--border-color);
            padding: 4px;
            background-color: var(--bg-card);
            filter: grayscale(100%);
            transition: filter 0.3s ease, border-color 0.3s ease;
        }

        .about-avatar:hover {
            filter: grayscale(0%);
        }

        /* ==================== FOOTER ==================== */
        footer {
            background-color: #0d0d0d;
            color: #ffffff;
            border-top: 1px solid #222222;
        }

        footer h5 {
            color: #ffffff;
            letter-spacing: 2px;
        }

        footer p {
            color: #cccccc;
        }

        footer a {
            color: #ffffff;
            text-decoration: none;
            transition: color 0.3s ease, opacity 0.3s ease;
        }

        footer a:hover {
            color: #999999;
        }

        footer hr {
            border-color: #333333;
            opacity: 1;
        }

        /* ==================== SCROLL TO TOP ==================== */
        #scrollTopBtn {
            position: fixed;
            right: 24px;
            bottom: 24px;
            z-index: 1050;
            width: 44px;
            height: 44px;
            border: 1px solid var(--border-color);
            border-radius: 0;
            background-color: var(--btn-bg);
            color: var(--btn-text);
            display: none;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
            transition: all 0.3s ease;
        }

        #scrollTopBtn:hover {
            background-color: var(--btn-hover-bg);
            color: var(--btn-hover-text);
        }

        @media (max-width: 575.98px) {
            #scrollTopBtn {
                right: 16px;
                bottom: 16px;
            }
        }
    </style>
</head>

<body>

    <!-- ==================== NAVBAR ==================== -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top py-3">
        <div class="container">

            <a class="navbar-brand" href="#hero">ANNSHOT.</a>

            <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#navbarContent"
                aria-controls="navbarContent" aria-expanded="false"
                aria-label="Buka navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarContent">
                <ul class="navbar-nav ms-auto align-items-lg-center text-center">
                    <li class="nav-item">
                        <a class="nav-link" href="#hero">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#article">Stories</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#gallery">Gallery</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#schedule">Schedule</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">About Me</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#footer">Contact</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php" target="_blank">Login</a>
                    </li>
                    <!-- Tombol Theme Switcher -->
                    <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
                        <button type="button" class="theme-toggle" id="themeToggle"
                            onclick="toggleTheme()" aria-label="Ganti tema tampilan">
                            <i class="bi bi-moon-stars-fill" id="themeIcon"></i>
                            <span id="themeText">Dark Mode</span>
                        </button>
                    </li>
                </ul>
            </div>

        </div>
    </nav>
    <!-- ================== AKHIR NAVBAR ================== -->


    <!-- ====================== HERO ====================== -->
    <section id="hero" class="py-5 py-lg-6">
        <div class="container py-lg-3">
            <div class="row align-items-center g-4 g-lg-5">

                <!-- Kolom Gambar (Kanan di Desktop, Atas di Mobile) -->
                <div class="col-12 col-lg-6 order-1 order-lg-2">
                    <div class="hero-image-wrapper">
                        <img src="image/hero.jpg"
                            class="hero-image"
                            alt="Fotografi hitam putih ANNSHOT">
                    </div>
                </div>

                <!-- Kolom Teks (Kiri di Desktop, Bawah di Mobile) -->
                <div class="col-12 col-lg-6 order-2 order-lg-1 text-center text-lg-start">

                    <p class="hero-label fw-semibold mb-2">
                        PHOTOGRAPHY &amp; VIDEOGRAPHY
                    </p>

                    <h1 class="display-3 hero-title mb-3">
                        ANNSHOT.
                    </h1>

                    <h2 class="hero-subtitle h4 mb-3">
                        Classic Elegance in Black and White.
                    </h2>

                    <p class="mb-4 mx-auto mx-lg-0" style="max-width: 460px;">
                        Every frame holds a story. Every moment becomes timeless.
                    </p>

                    <!-- Tanggal & Waktu Sejajar -->
                    <div class="mb-4">
                        <div class="datetime-panel" aria-live="polite">
                            <i class="bi bi-clock"></i>
                            <span id="currentDate">Memuat tanggal...</span>
                            <span class="datetime-divider"></span>
                            <strong id="currentTime">00:00:00</strong>
                        </div>
                    </div>

                    <!-- Tombol CTA -->
                    <div>
                        <a href="#gallery" class="btn-annshot">
                            EXPLORE GALLERY
                        </a>
                    </div>

                </div>

            </div>
        </div>
    </section>
    <!-- ==================== AKHIR HERO ==================== -->


    <!-- ===================== ARTICLE ===================== -->
    <section id="article" class="py-5">
        <div class="container py-lg-2">

            <div class="text-center mb-5">
                <p class="section-label mb-2">BEHIND THE FRAME</p>
                <h2 class="fw-bold">Stories &amp; Perspectives</h2>
                <p class="mb-0">
                    Cerita, pengalaman, dan perspektif di balik setiap karya visual.
                </p>
            </div>

            <div class="row row-cols-1 row-cols-md-3 g-4">
                <?php
                $sql = "SELECT * FROM article ORDER BY tanggal DESC";
                $hasil = $conn->query($sql);

                if ($hasil && $hasil->num_rows > 0) {
                    while ($row = $hasil->fetch_assoc()) {
                        $gambar_file = trim($row['gambar'] ?? '');
                        $gambar_path = 'image/' . $gambar_file;
                ?>
                    <!-- col begin -->
                    <div class="col">
                        <div class="card h-100 article-card">
                            <?php if ($gambar_file !== '' && file_exists($gambar_path)) { ?>
                                <img src="<?= htmlspecialchars($gambar_path, ENT_QUOTES) ?>"
                                    class="card-img-top"
                                    alt="<?= htmlspecialchars($row['judul'], ENT_QUOTES) ?>" />
                            <?php } ?>
                            <div class="card-body">
                                <h5 class="card-title"><?= htmlspecialchars($row['judul'], ENT_QUOTES) ?></h5>
                                <p class="card-text">
                                    <?= nl2br(htmlspecialchars($row['isi'], ENT_QUOTES)) ?>
                                </p>
                            </div>
                            <div class="card-footer">
                                <small>
                                    <?= htmlspecialchars($row['tanggal'], ENT_QUOTES) ?>
                                </small>
                            </div>
                        </div>
                    </div>
                    <!-- col end -->
                <?php
                    }
                } else {
                ?>
                    <div class="col-12 text-center">
                        <p class="mb-0">Belum ada cerita artikel yang tersedia.</p>
                    </div>
                <?php
                }
                ?>
            </div>
        </div>
    </section>
    <!-- =================== AKHIR ARTICLE =================== -->


    <!-- ===================== GALLERY ===================== -->
    <section id="gallery" class="py-5">
        <div class="container py-lg-2">

            <div class="text-center mb-5">
                <p class="section-label mb-2">SELECTED WORKS</p>
                <h2 class="fw-bold">The Gallery</h2>
                <p class="mb-0">
                    A collection of moments, stories, and perspectives.
                </p>
            </div>

            <div class="row g-3 g-md-4">
                <?php
                $sql_gallery = "SELECT * FROM gallery ORDER BY tanggal DESC";
                $hasil_gallery = $conn->query($sql_gallery);

                if ($hasil_gallery && $hasil_gallery->num_rows > 0) {
                    while ($row_gal = $hasil_gallery->fetch_assoc()) {
                        $gal_file = trim($row_gal['gambar'] ?? '');
                        $gal_path = 'image/' . $gal_file;
                        if ($gal_file !== '' && file_exists($gal_path)) {
                ?>
                    <div class="col-6 col-md-4">
                        <div class="gallery-item">
                            <img src="<?= htmlspecialchars($gal_path, ENT_QUOTES) ?>"
                                class="gallery-image"
                                alt="<?= htmlspecialchars($row_gal['judul'], ENT_QUOTES) ?>"
                                title="<?= htmlspecialchars($row_gal['judul'], ENT_QUOTES) ?>">
                        </div>
                    </div>
                <?php
                        }
                    }
                } else {
                ?>
                    <div class="col-6 col-md-4">
                        <div class="gallery-item">
                            <img src="image/MONYET.jpg" class="gallery-image" alt="Karya fotografi pertama">
                        </div>
                    </div>
                    <div class="col-6 col-md-4">
                        <div class="gallery-item">
                            <img src="image/DRONE.jpg" class="gallery-image" alt="Karya fotografi kedua">
                        </div>
                    </div>
                    <div class="col-6 col-md-4">
                        <div class="gallery-item">
                            <img src="image/PINGGIR PANTAI.jpeg" class="gallery-image" alt="Karya fotografi ketiga">
                        </div>
                    </div>
                    <div class="col-6 col-md-4">
                        <div class="gallery-item">
                            <img src="image/SPEED.jpg" class="gallery-image" alt="Karya fotografi keempat">
                        </div>
                    </div>
                    <div class="col-6 col-md-4">
                        <div class="gallery-item">
                            <img src="image/BASKET DCS 3.jpg" class="gallery-image" alt="Karya fotografi kelima">
                        </div>
                    </div>
                    <div class="col-6 col-md-4">
                        <div class="gallery-item">
                            <img src="image/MUSIK 3.jpg" class="gallery-image" alt="Karya fotografi keenam">
                        </div>
                    </div>
                <?php
                }
                ?>
            </div>
        </div>
    </section>
    <!-- =================== AKHIR GALLERY =================== -->


    <!-- ===================== SCHEDULE ===================== -->
    <section id="schedule" class="py-5">
        <div class="container py-lg-2">

            <div class="text-center mb-5">
                <p class="section-label mb-2">MY WEEKLY PLAN</p>
                <h2 class="fw-bold">Weekly Schedule</h2>
                <p class="mb-0">
                    Jadwal kegiatan dan aktivitas saya selama satu minggu.
                </p>
            </div>

            <div class="row g-3 g-md-4 justify-content-center">

                <!-- Senin -->
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="card h-100 article-card">
                        <div class="card-body p-4">
                            <h5 class="card-title mb-2">Senin</h5>
                            <p class="card-text mb-0">
                                Kuliah dan mengerjakan tugas.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Selasa -->
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="card h-100 article-card">
                        <div class="card-body p-4">
                            <h5 class="card-title mb-2">Selasa</h5>
                            <p class="card-text mb-0">
                                Kuliah dan belajar pemrograman.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Rabu -->
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="card h-100 article-card">
                        <div class="card-body p-4">
                            <h5 class="card-title mb-2">Rabu</h5>
                            <p class="card-text mb-0">
                                Kuliah dan kegiatan organisasi.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Kamis -->
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="card h-100 article-card">
                        <div class="card-body p-4">
                            <h5 class="card-title mb-2">Kamis</h5>
                            <p class="card-text mb-0">
                                Kuliah, mengerjakan proyek, dan mengembangkan kemampuan fotografi.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Jumat -->
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="card h-100 article-card">
                        <div class="card-body p-4">
                            <h5 class="card-title mb-2">Jumat</h5>
                            <p class="card-text mb-0">
                                Kuliah dan menyelesaikan tugas.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Sabtu -->
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="card h-100 article-card">
                        <div class="card-body p-4">
                            <h5 class="card-title mb-2">Sabtu</h5>
                            <p class="card-text mb-0">
                                Fotografi dan videografi.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Minggu -->
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="card h-100 article-card">
                        <div class="card-body p-4">
                            <h5 class="card-title mb-2">Minggu</h5>
                            <p class="card-text mb-0">
                                Istirahat dan persiapan kegiatan minggu depan.
                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <!-- =================== AKHIR SCHEDULE =================== -->


    <!-- ===================== ABOUT ME ===================== -->
    <section id="about" class="py-5 border-top" style="border-color: var(--border-color) !important;">
        <div class="container py-lg-2">

            <div class="text-center mb-5">
                <p class="section-label mb-2">GET TO KNOW ME</p>
                <h2 class="fw-bold">About Me</h2>
            </div>

            <div class="about-wrapper d-flex flex-column flex-md-row align-items-center gap-4 gap-md-5">

                <!-- Foto profil -->
                <div class="flex-shrink-0">
                    <img src="image/FOTO TIAN.jpg"
                        alt="Foto profil pemilik ANNSHOT"
                        class="rounded-circle about-avatar">
                </div>

                <!-- Informasi diri -->
                <div class="text-center text-md-start">
                    <h3 class="fw-bold mb-3">Christian Ahimelekh Budiono</h3>

                    <p class="mb-3">
                        Mahasiswa Teknik Informatika Universitas Dian Nuswantoro
                        yang memiliki minat di bidang fotografi, videografi,
                        dan teknologi.
                    </p>

                    <p class="mb-0">
                        Melalui ANNSHOT, saya mengabadikan berbagai momen
                        dan cerita melalui karya visual dengan pendekatan
                        sederhana, klasik, dan timeless.
                    </p>
                </div>

            </div>
        </div>
    </section>
    <!-- =================== AKHIR ABOUT ME =================== -->


    <!-- ====================== FOOTER ====================== -->
    <footer id="footer" class="py-5">
        <div class="container">

            <div class="row align-items-center text-center text-md-start g-4">

                <div class="col-md-6">
                    <h5 class="fw-bold mb-2">ANNSHOT.</h5>

                    <p class="mb-1 fw-semibold text-white">
                        Classic Elegance in Black and White.
                    </p>

                    <p class="small text-white-50 mb-0">
                        Every frame holds a story.
                    </p>
                </div>

                <div class="col-md-6 text-md-end">
                    <p class="small fw-semibold letter-spacing-1 mb-2 text-white-50">
                        CONNECT WITH ANNSHOT
                    </p>

                    <a href="https://www.instagram.com/ANNSHOT" target="_blank" rel="noopener"
                        aria-label="Instagram" class="fs-4 me-3">
                        <i class="bi bi-instagram"></i>
                    </a>

                    <a href="https://wa.me/6289697312400" target="_blank" rel="noopener"
                        aria-label="WhatsApp" class="fs-4 me-3">
                        <i class="bi bi-whatsapp"></i>
                    </a>

                    <a href="https://youtube.com/@chrstianbud?si=S5vlRTzhcHrv79H-" target="_blank" rel="noopener"
                        aria-label="YouTube" class="fs-4">
                        <i class="bi bi-youtube"></i>
                    </a>
                </div>

            </div>

            <hr class="my-4">

            <p class="text-center small text-white-50 mb-0">
                &copy; 2026 ANNSHOT. All Rights Reserved.
            </p>

        </div>
    </footer>
    <!-- ==================== AKHIR FOOTER ==================== -->


    <!-- ===================== SCROLL TO TOP ===================== -->
    <button type="button" id="scrollTopBtn" onclick="scrollToTop()"
        aria-label="Kembali ke atas" title="Kembali ke atas">
        <i class="bi bi-arrow-up"></i>
    </button>


    <!-- ===================== JAVASCRIPT ===================== -->
    <script>
        // 1. MENAMPILKAN TANGGAL DAN WAKTU
        function updateDateTime() {
            const now = new Date();

            const dateOptions = {
                weekday: 'long',
                day: 'numeric',
                month: 'long',
                year: 'numeric'
            };

            const timeOptions = {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: false
            };

            document.getElementById('currentDate').textContent =
                now.toLocaleDateString('id-ID', dateOptions);

            document.getElementById('currentTime').textContent =
                now.toLocaleTimeString('id-ID', timeOptions).replace(/\./g, ':');
        }

        // 2. THEME SWITCHER (DENGAN PENYIMPANAN LOCALSTORAGE)
        function applyTheme(isDark) {
            const body = document.body;
            const themeIcon = document.getElementById('themeIcon');
            const themeText = document.getElementById('themeText');

            if (!themeIcon || !themeText) return;

            if (isDark) {
                body.classList.add('dark-theme');
                themeIcon.className = 'bi bi-sun-fill';
                themeText.textContent = 'Light Mode';
            } else {
                body.classList.remove('dark-theme');
                themeIcon.className = 'bi bi-moon-stars-fill';
                themeText.textContent = 'Dark Mode';
            }
        }

        function toggleTheme() {
            const isDark = !document.body.classList.contains('dark-theme');
            applyTheme(isDark);
            localStorage.setItem('annshot-theme', isDark ? 'dark' : 'light');
        }

        // Memuat preferensi tema saat halaman pertama kali dibuka
        (function initTheme() {
            const savedTheme = localStorage.getItem('annshot-theme');
            if (savedTheme === 'dark') {
                applyTheme(true);
            }
        })();

        // 3. SCROLL TO TOP
        function scrollToTop() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        }

        // 4. MENAMPILKAN TOMBOL SCROLL TO TOP SAAT HALAMAN DIGULIR
        window.addEventListener('scroll', function () {
            const scrollButton = document.getElementById('scrollTopBtn');
            if (window.scrollY > 250) {
                scrollButton.style.display = 'flex';
            } else {
                scrollButton.style.display = 'none';
            }
        });

        // 5. MEMPERBARUI JAM SETIAP SATU DETIK
        updateDateTime();
        setInterval(updateDateTime, 1000);
    </script>

    <!-- Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>