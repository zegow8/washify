<?php
session_start();
include 'koneksi.php';

if (isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $konfirmasi = $_POST['konfirmasi_password'];
    
    if ($password != $konfirmasi) {
        $error = "Password dan konfirmasi password tidak sama!";
    } else {
        $check = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
        if (mysqli_num_rows($check) > 0) {
            $error = "Username sudah terdaftar!";
        } else {
            $password_hash = md5($password);
            $query = "INSERT INTO users (username, password, nama_lengkap, role) 
                      VALUES ('$username', '$password_hash', '$username', 'customer')";
            
            if (mysqli_query($conn, $query)) {
                $success = "Pendaftaran berhasil! Silakan login.";
            } else {
                $error = "Gagal mendaftar: " . mysqli_error($conn);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
    <title>Register - Washify</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', 'Inter', system-ui, -apple-system, sans-serif;
            background: #ffffff;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
        }

        .container {
            width: 100%;
            max-width: 460px;
            animation: fadeInScale 0.55s cubic-bezier(0.2, 0.9, 0.4, 1.1);
        }

        @keyframes fadeInScale {
            0% {
                opacity: 0;
                transform: scale(0.95) translateY(15px);
            }
            100% {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        .auth-box {
            background: white;
            border-radius: 32px;
            padding: 40px 32px;
            box-shadow: 0 25px 45px -12px rgba(0,0,0,0.65), 0 0 0 1px #800000, 0 30px 40px -18px #000000;
            transition: transform 0.28s ease, box-shadow 0.3s ease;
            border: 1px solid rgba(128,0,0,0.15);
        }

        .auth-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 32px 50px -14px black, 0 0 0 2px #800000, 0 35px 45px -18px #000000dd;
        }

        .auth-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .auth-header h1 {
            font-size: 2.5rem;
            font-weight: 800;
            color: #800000;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            letter-spacing: -0.5px;
        }

        .auth-header h1 span {
            font-size: 2.5rem;
        }

        .auth-header p {
            color: #800000;
            font-weight: 600;
            font-size: 0.9rem;
            background: rgba(128,0,0,0.07);
            display: inline-block;
            padding: 5px 16px;
            border-radius: 40px;
        }

        .error {
            background: #fff0f0;
            border-left: 5px solid #800000;
            color: #a11;
            padding: 12px 16px;
            border-radius: 24px;
            margin-bottom: 24px;
            font-weight: 600;
            font-size: 0.85rem;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            animation: errorShake 0.5s ease-out;
        }

        .success {
            background: #e8f5e9;
            border-left: 5px solid #2e7d32;
            color: #1e5a1e;
            padding: 12px 16px;
            border-radius: 24px;
            margin-bottom: 24px;
            font-weight: 600;
            font-size: 0.85rem;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            animation: fadeInUp 0.4s ease;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes errorShake {
            0% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
            100% { transform: translateX(0); }
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-weight: 700;
            margin-bottom: 6px;
            color: #800000;
            font-size: 0.8rem;
            letter-spacing: 0.4px;
        }

        .form-group input {
            width: 100%;
            padding: 14px 18px;
            font-size: 1rem;
            border: 1.5px solid #e2c7c7;
            border-radius: 48px;
            background: white;
            transition: 0.2s;
            outline: none;
            font-weight: 500;
            color: #1e1e1e;
            -webkit-appearance: none;
            appearance: none;
        }

        .form-group input:focus {
            border-color: #800000;
            box-shadow: 0 0 0 4px rgba(128,0,0,0.15);
        }

        .form-group input::placeholder {
            color: #bbb;
            font-weight: 400;
        }

        .btn-primary {
            background: #800000;
            color: white;
            border: none;
            width: 100%;
            padding: 14px;
            font-size: 1rem;
            font-weight: 800;
            border-radius: 48px;
            cursor: pointer;
            transition: 0.2s;
            box-shadow: 0 10px 18px -10px rgba(0,0,0,0.4);
            margin-top: 8px;
            letter-spacing: 0.8px;
        }

        .btn-primary:hover {
            background: #9e1a1a;
            transform: scale(1.01);
            box-shadow: 0 14px 24px -10px black;
        }

        .btn-primary:active {
            transform: scale(0.98);
        }

        .auth-footer {
            text-align: center;
            margin-top: 28px;
            color: #5e3a3a;
            font-weight: 500;
            font-size: 0.8rem;
        }

        .auth-footer a {
            color: #800000;
            text-decoration: none;
            font-weight: 800;
            border-bottom: 2px solid rgba(128,0,0,0.25);
            transition: 0.2s;
        }

        .auth-footer a:hover {
            color: #bc2f2f;
            border-bottom-color: #800000;
        }

        /* ========== RESPONSIVE HP ========== */
        @media (max-width: 600px) {
            body {
                padding: 12px;
            }
            
            .auth-box {
                padding: 28px 22px;
                border-radius: 28px;
            }
            
            .auth-header {
                margin-bottom: 24px;
            }
            
            .auth-header h1 {
                font-size: 2rem;
            }
            
            .auth-header h1 span {
                font-size: 2rem;
            }
            
            .auth-header p {
                font-size: 0.8rem;
                padding: 4px 14px;
            }
            
            .error, .success {
                padding: 10px 14px;
                font-size: 0.8rem;
                margin-bottom: 20px;
                border-radius: 20px;
            }
            
            .form-group {
                margin-bottom: 16px;
            }
            
            .form-group label {
                font-size: 0.75rem;
                margin-bottom: 5px;
            }
            
            .form-group input {
                padding: 12px 16px;
                font-size: 0.95rem;
                border-radius: 40px;
            }
            
            .btn-primary {
                padding: 12px;
                font-size: 0.95rem;
                border-radius: 40px;
                margin-top: 4px;
            }
            
            .auth-footer {
                margin-top: 24px;
                font-size: 0.75rem;
            }
        }

        /* Untuk HP kecil (max 400px) */
        @media (max-width: 400px) {
            body {
                padding: 8px;
            }
            
            .auth-box {
                padding: 22px 18px;
                border-radius: 24px;
            }
            
            .auth-header h1 {
                font-size: 1.7rem;
            }
            
            .auth-header h1 span {
                font-size: 1.7rem;
            }
            
            .form-group input {
                padding: 10px 14px;
                font-size: 0.9rem;
            }
            
            .btn-primary {
                padding: 10px;
                font-size: 0.9rem;
            }
        }

        /* Untuk layar sangat kecil (max 320px) */
        @media (max-width: 320px) {
            .auth-box {
                padding: 18px 14px;
            }
            
            .auth-header h1 {
                font-size: 1.5rem;
            }
            
            .auth-header p {
                font-size: 0.7rem;
            }
            
            .form-group input {
                padding: 8px 12px;
                font-size: 0.85rem;
            }
            
            .btn-primary {
                padding: 8px;
                font-size: 0.85rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="auth-box">
            <div class="auth-header">
                <h1>
                    <span>🧼</span> Washify
                </h1>
                <p>Daftar akun baru</p>
            </div>
            
            <?php if ($error): ?>
                <div class="error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" placeholder="Username" required autocomplete="off">
                </div>
                
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Password" required>
                </div>
                
                <div class="form-group">
                    <label>Konfirmasi Password</label>
                    <input type="password" name="konfirmasi_password" placeholder="Ulangi password" required>
                </div>
                
                <button type="submit" class="btn-primary">DAFTAR →</button>
            </form>
            
            <p class="auth-footer">
                Sudah punya akun? <a href="login.php">Login di sini</a>
            </p>
        </div>
    </div>
</body>
</html>