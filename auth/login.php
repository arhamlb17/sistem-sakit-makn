<?php
session_start();
require_once "../config/database.php";

// Redirect jika sudah login
if (isset($_SESSION['login'])) {
    $path = ($_SESSION['role'] == 'pembina') ? '../pembina/dashboard.php' : '../guru/dashboard.php';
    header("Location: $path");
    exit;
}

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id();
        $_SESSION['login']    = true;
        $_SESSION['id']       = $user['id'];
        $_SESSION['nama']     = $user['nama'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role']     = strtolower($user['role']);

        $redirect = ($_SESSION['role'] == 'pembina') ? '../pembina/dashboard.php' : '../guru/dashboard.php';
        header("Location: $redirect");
        exit;
    } else {
        $error = "Akses ditolak. Cek kembali data Anda.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | SIKAS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --bg-dark: #0f172a; /* Slate Dark */
            --accent: #6366f1;  /* Indigo */
            --input-bg: #f8fafc;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-dark);
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            color: #fff;
        }

        /* Card: Ukuran Lebih Ramping & Modern */
        .login-card {
            background: #ffffff;
            border-radius: 24px;
            padding: 40px 35px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            width: 100%;
            max-width: 420px; /* Ukuran proporsional */
            color: #1e293b;
        }

        .header-text h2 {
            font-weight: 700;
            letter-spacing: -1px;
            color: #0f172a;
        }

        .header-text p {
            font-size: 0.9rem;
            color: #64748b;
        }

        /* Icon Kesehatan 2D Sederhana */
        .health-icon-2d {
            width: 70px;
            height: 70px;
            margin: 0 auto 15px;
            background-color: #f0f4ff;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--accent);
        }

        .health-icon-2d svg {
            width: 40px;
            height: 40px;
            fill: none;
            stroke: currentColor;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .form-label {
            font-size: 0.85rem;
            font-weight: 600;
            color: #475569;
            margin-bottom: 6px;
        }

        .form-control {
            background-color: var(--input-bg);
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 0.95rem;
            transition: all 0.2s;
        }

        .form-control:focus {
            background-color: #fff;
            border-color: var(--accent);
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
        }

        .btn-login {
            background-color: var(--accent);
            border: none;
            border-radius: 12px;
            padding: 12px;
            font-weight: 600;
            color: white;
            width: 100%;
            margin-top: 10px;
            transition: opacity 0.2s;
        }

        .btn-login:hover {
            opacity: 0.9;
            color: white;
        }

        .alert-error {
            background-color: #fef2f2;
            color: #dc2626;
            border: 1px solid #fee2e2;
            font-size: 0.85rem;
            border-radius: 10px;
            padding: 10px;
        }

        .footer-brand {
            font-size: 0.75rem;
            color: #94a3b8;
            margin-top: 30px;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="container d-flex justify-content-center px-3">
    <div class="login-card">
        <div class="header-text text-center mb-4">
            <!-- Icon Kesehatan 2D - Stetoskop -->
            <div class="health-icon-2d">
                <svg viewBox="0 0 24 24">
                    <path d="M6 14h.5a2.5 2.5 0 0 0 0-5H6" />
                    <path d="M18 14h-.5a2.5 2.5 0 0 1 0-5H18" />
                    <path d="M12 5v14" />
                    <circle cx="12" cy="12" r="2" />
                    <circle cx="18" cy="12" r="2" />
                    <circle cx="6" cy="12" r="2" />
                </svg>
            </div>
            <h2>SIKAS</h2>
            <p>Sistem Informasi Kesehatan Asrama</p>
        </div>

        <?php if (isset($error)): ?>
            <div class="alert alert-error text-center mb-3">
                <?= $error ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" placeholder="admin123" required autocomplete="off">
            </div>
            
            <div class="mb-4">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>
            
            <button type="submit" name="login" class="btn btn-login">
                Masuk
            </button>
        </form>
        
        <div class="footer-brand">
            &copy; <?= date('Y') ?> • Manajemen Kesehatan Asrama
        </div>
    </div>
</div>

</body>
</html>