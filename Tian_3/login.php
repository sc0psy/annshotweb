<?php
// memulai session atau melanjutkan session yang sudah ada
session_start();

// menyertakan code dari file koneksi
include "koneksi.php";

// cek jika sudah ada user yang login arahkan ke halaman admin
if (isset($_SESSION['username'])) {
    header("location:admin.php");
    exit;
}

$error_msg = "";

// cek apakah ada request dengan method POST yang dilakukan
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $userInput = trim($_POST['user'] ?? '');
    $passInput = $_POST['pass'] ?? '';

    if ($userInput === "") {
        $error_msg = "Username tidak boleh kosong!";
    } elseif ($passInput === "") {
        $error_msg = "Password tidak boleh kosong!";
    } else {
        $username = $userInput;
        $password = md5($passInput);

        // prepared statement
        $stmt = $conn->prepare("SELECT id, username FROM user WHERE username = ? AND password = ?");
        $stmt->bind_param("ss", $username, $password);
        $stmt->execute();
        $hasil = $stmt->get_result();
        $row = $hasil->fetch_assoc();
        $stmt->close();

        if (!empty($row)) {
            // Membuat session ID baru setelah login berhasil
            session_regenerate_id(true);
            $_SESSION['username'] = $row['username'];
            header("location:admin.php");
            exit;
        } else {
            $error_msg = "Username atau password salah.";
        }
    }
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login | ANNSHOT.</title>
    <link rel="icon" type="image/png" href="image/profil web.jpeg" />

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />

    <style>
        body {
            font-family: 'Montserrat', Arial, sans-serif;
            background-color: #f5f5f5;
            color: #111111;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }

        .login-card {
            background-color: #ffffff;
            border: 1px solid #e2e2e2;
            border-radius: 0;
        }

        .brand-title {
            font-weight: 900;
            letter-spacing: 3px;
        }

        .form-control {
            border-radius: 0;
            border-color: #cccccc;
            padding: 12px 14px;
            font-size: 0.9rem;
        }

        .form-control:focus {
            border-color: #111111;
            box-shadow: none;
        }

        .btn-login {
            background-color: #111111;
            color: #ffffff;
            border: 1px solid #111111;
            border-radius: 0;
            padding: 12px 20px;
            font-size: 0.82rem;
            font-weight: 700;
            letter-spacing: 1.5px;
            transition: all 0.25s ease;
        }

        .btn-login:hover {
            background-color: #ffffff;
            color: #111111;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-12 col-sm-8 col-md-5 col-lg-4">
                <div class="card login-card p-4 p-md-5">
                    <div class="text-center mb-4">
                        <i class="bi bi-camera h1 d-block mb-2"></i>
                        <h1 class="h4 brand-title mb-1">ANNSHOT.</h1>
                        <p class="small text-secondary mb-0">Admin Panel Sign In</p>
                    </div>

                    <?php if ($error_msg !== ""): ?>
                        <div class="alert alert-dark rounded-0 py-2 px-3 small" role="alert">
                            <?= htmlspecialchars($error_msg, ENT_QUOTES) ?>
                        </div>
                    <?php endif; ?>

                    <form id="loginForm" action="" method="post">
                        <div class="mb-3">
                            <input
                                type="text"
                                id="user"
                                name="user"
                                class="form-control"
                                placeholder="Username"
                                autocomplete="username"
                            />
                        </div>

                        <div class="mb-4">
                            <input
                                type="password"
                                id="pass"
                                name="pass"
                                class="form-control"
                                placeholder="Password"
                                autocomplete="current-password"
                            />
                        </div>

                        <div class="d-grid mb-3">
                            <button type="submit" class="btn btn-login">LOGIN</button>
                        </div>

                        <div class="text-center">
                            <a href="index.php" class="small text-secondary text-decoration-none">
                                &larr; Kembali ke Beranda
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById("loginForm").addEventListener("submit", function (event) {
            const user = document.getElementById("user").value.trim();
            const pass = document.getElementById("pass").value;

            if (user === "") {
                alert("Username tidak boleh kosong!");
                event.preventDefault();
                return;
            }

            if (pass === "") {
                alert("Password tidak boleh kosong!");
                event.preventDefault();
                return;
            }
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>