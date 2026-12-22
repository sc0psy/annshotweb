<?php
session_start();
include_once "koneksi.php";
include_once "upload_foto.php";

if (!isset($_SESSION['username']) || $_SESSION['username'] === '') {
    header("Location: login.php");
    exit;
}

$allowed = ['dashboard', 'article', 'gallery'];
$page = (isset($_GET['page']) && in_array($_GET['page'], $allowed, true) && file_exists($_GET['page'] . ".php"))
    ? $_GET['page']
    : 'dashboard';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ANNSHOT | Admin</title>
    <link rel="icon" type="image/png" href="image/profil web.jpeg">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-primary: #ffffff;
            --bg-secondary: #f5f5f5;
            --bg-card: #ffffff;
            --text-primary: #111111;
            --text-body: #222222;
            --text-muted: #555555;
            --border-color: #e2e2e2;
            --btn-bg: #111111;
            --btn-text: #ffffff;
        }
        body.dark-theme {
            --bg-primary: #121212;
            --bg-secondary: #1b1b1b;
            --bg-card: #1e1e1e;
            --text-primary: #f5f5f5;
            --text-body: #e4e4e4;
            --text-muted: #a8a8a8;
            --border-color: #333333;
            --btn-bg: #f5f5f5;
            --btn-text: #111111;
        }
        body {
            font-family: 'Montserrat', Arial, sans-serif;
            background-color: var(--bg-primary);
            color: var(--text-body);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: background-color 0.25s ease, color 0.25s ease;
        }
        h1, h2, h3, h4, h5, .navbar-brand {
            font-family: 'Montserrat', Arial, sans-serif;
            font-weight: 800;
            color: var(--text-primary);
        }
        .navbar {
            background-color: #0d0d0d;
            border-bottom: 1px solid #222222;
        }
        .navbar-brand {
            color: #ffffff !important;
            letter-spacing: 3px;
        }
        .navbar .nav-link {
            color: #cccccc;
            font-size: 0.85rem;
            font-weight: 500;
            letter-spacing: 1px;
            padding: 0.5rem 0.9rem;
        }
        .navbar .nav-link:hover,
        .navbar .nav-link.active {
            color: #ffffff;
        }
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
            cursor: pointer;
            transition: all 0.25s ease;
        }
        .theme-toggle:hover {
            color: #111111;
            background: #ffffff;
            border-color: #ffffff;
        }
        .btn-mono {
            background-color: var(--btn-bg);
            color: var(--btn-text);
            border: 1px solid var(--btn-bg);
            border-radius: 0;
            font-size: 0.8rem;
            font-weight: 700;
            letter-spacing: 1px;
            padding: 9px 18px;
        }
        .btn-mono:hover {
            opacity: 0.9;
            color: var(--btn-text);
        }
        footer {
            background-color: #0d0d0d;
            color: #ffffff;
            border-top: 1px solid #222222;
            margin-top: auto;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top py-3">
        <div class="container">
            <a class="navbar-brand" href="admin.php">ANNSHOT.</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNav" aria-controls="adminNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="adminNav">
                <ul class="navbar-nav ms-auto align-items-lg-center text-center">
                    <li class="nav-item">
                        <a class="nav-link <?= ($page === 'dashboard') ? 'active fw-bold' : '' ?>" href="admin.php?page=dashboard">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($page === 'article') ? 'active fw-bold' : '' ?>" href="admin.php?page=article">Article</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($page === 'gallery') ? 'active fw-bold' : '' ?>" href="admin.php?page=gallery">Gallery</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle fw-bold text-white" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <?= htmlspecialchars($_SESSION['username'], ENT_QUOTES) ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end rounded-0">
                            <li><a class="dropdown-item" href="index.php">Lihat Beranda</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="logout.php">Logout</a></li>
                        </ul>
                    </li>
                    <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
                        <button type="button" class="theme-toggle" id="themeToggle" onclick="toggleTheme()" aria-label="Ganti tema tampilan">
                            <i class="bi bi-moon-stars-fill" id="themeIcon"></i>
                            <span id="themeText">Dark Mode</span>
                        </button>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main id="content" class="py-5" style="min-height: 460px;">
        <div class="container">
            <h1 class="display-6 fw-bold pb-2 mb-4 border-bottom" style="border-color: var(--border-color) !important;">
                <?= ucfirst($page) ?>
            </h1>
            <?php include $page . ".php"; ?>
        </div>
    </main>

    <footer class="py-4">
        <div class="container text-center">
            <div class="mb-2">
                <a href="https://www.instagram.com/ANNSHOT" target="_blank" rel="noopener" class="text-white fs-5 me-3"><i class="bi bi-instagram"></i></a>
                <a href="https://wa.me/6289697312400" target="_blank" rel="noopener" class="text-white fs-5 me-3"><i class="bi bi-whatsapp"></i></a>
                <a href="https://youtube.com/@chrstianbud?si=S5vlRTzhcHrv79H-" target="_blank" rel="noopener" class="text-white fs-5"><i class="bi bi-youtube"></i></a>
            </div>
            <p class="small text-white-50 mb-0">&copy; 2026 ANNSHOT. All Rights Reserved.</p>
        </div>
    </footer>

    <script>
        function applyTheme(isDark) {
            const body = document.body;
            const icon = document.getElementById('themeIcon');
            const text = document.getElementById('themeText');
            if (isDark) {
                body.classList.add('dark-theme');
                icon.className = 'bi bi-sun-fill';
                text.textContent = 'Light Mode';
            } else {
                body.classList.remove('dark-theme');
                icon.className = 'bi bi-moon-stars-fill';
                text.textContent = 'Dark Mode';
            }
        }

        function toggleTheme() {
            const isDark = !document.body.classList.contains('dark-theme');
            applyTheme(isDark);
            localStorage.setItem('annshot-theme', isDark ? 'dark' : 'light');
        }

        (function initTheme() {
            if (localStorage.getItem('annshot-theme') === 'dark') {
                applyTheme(true);
            }
        })();
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
