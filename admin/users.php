<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['id_user']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

$users = mysqli_query($conn, "SELECT * FROM users WHERE role = 'customer' ORDER BY id_user DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
    <title>Data User - Washify Admin</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', 'Inter', system-ui, sans-serif;
            background: #ffffff;
            min-height: 100vh;
            padding: 16px;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            animation: fadeInScale 0.55s cubic-bezier(0.2, 0.9, 0.4, 1.1);
        }

        @keyframes fadeInScale {
            0% {
                opacity: 0;
                transform: scale(0.97) translateY(15px);
            }
            100% {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        /* Top Bar */
        .top-bar {
            background: white;
            border-radius: 24px;
            padding: 16px 24px;
            margin-bottom: 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 8px 20px -8px rgba(0,0,0,0.35), 0 0 0 1px #800000;
            transition: all 0.25s ease;
        }

        .top-bar:hover {
            box-shadow: 0 12px 25px -10px black, 0 0 0 2px #800000;
            transform: translateY(-2px);
        }

        .logo h1 {
            font-size: 1.4rem;
            color: #800000;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .user-info {
            display: flex;
            gap: 12px;
            align-items: center;
            flex-wrap: wrap;
        }

        .user-info span {
            color: #800000;
            font-weight: 600;
            font-size: 0.85rem;
        }

        .user-info a {
            color: #800000;
            text-decoration: none;
            font-weight: 600;
            padding: 6px 12px;
            border-radius: 40px;
            transition: 0.2s;
            border: 1px solid rgba(128,0,0,0.2);
            font-size: 0.8rem;
        }

        .user-info a:hover {
            background: #800000;
            color: white;
            transform: scale(1.02);
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        }

        /* Nav Tabs */
        .nav-tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 24px;
            flex-wrap: wrap;
        }

        .nav-tabs a {
            background: white;
            color: #800000;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 40px;
            font-weight: 700;
            transition: 0.2s;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            border: 1px solid rgba(128,0,0,0.15);
            font-size: 0.85rem;
        }

        .nav-tabs a:hover {
            background: #800000;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 8px 18px -8px black;
        }

        .nav-tabs a.active {
            background: #800000;
            color: white;
            box-shadow: 0 6px 14px -6px rgba(0,0,0,0.4);
        }

        /* Card */
        .card {
            background: white;
            border-radius: 24px;
            padding: 24px;
            margin-bottom: 24px;
            box-shadow: 0 12px 28px -10px rgba(0,0,0,0.4), 0 0 0 1px #800000;
            transition: all 0.25s ease;
        }

        .card:hover {
            box-shadow: 0 20px 35px -12px black, 0 0 0 2px #800000;
        }

        .card h3 {
            color: #800000;
            margin-bottom: 16px;
            font-size: 1.3rem;
            border-left: 4px solid #800000;
            padding-left: 14px;
        }

        /* Table */
        .table-responsive {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            min-width: 700px;
        }

        .table th {
            background: rgba(128,0,0,0.05);
            color: #800000;
            padding: 12px 10px;
            text-align: left;
            font-weight: 700;
            font-size: 0.75rem;
        }

        .table td {
            padding: 12px 10px;
            border-bottom: 1px solid #f0e0e0;
            color: #333;
            font-size: 0.75rem;
        }

        .table tr:hover {
            background: rgba(128,0,0,0.02);
        }

        /* Footer */
        footer {
            text-align: center;
            padding: 20px;
            background: white;
            border-radius: 24px;
            box-shadow: 0 8px 20px -8px rgba(0,0,0,0.35), 0 0 0 1px #800000;
            transition: all 0.25s ease;
        }

        footer:hover {
            box-shadow: 0 12px 25px -10px black, 0 0 0 2px #800000;
        }

        .social-icons {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-bottom: 12px;
        }

        .social-icons a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 44px;
            background: #800000;
            border-radius: 50%;
            text-decoration: none;
            transition: all 0.25s ease;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }

        .social-icons a:hover {
            transform: translateY(-5px) scale(1.05);
            box-shadow: 0 8px 20px rgba(0,0,0,0.3);
            background: #9e1a1a;
        }

        .social-icons svg {
            width: 22px;
            height: 22px;
            fill: white;
        }

        footer p {
            color: #800000;
            font-size: 0.7rem;
            font-weight: 500;
        }

        /* Empty state */
        .empty-state {
            text-align: center;
            padding: 40px;
            color: #800000;
            font-size: 0.9rem;
        }

        /* ========== RESPONSIVE HP ========== */
        @media (max-width: 768px) {
            body {
                padding: 12px;
            }
            
            .top-bar {
                flex-direction: column;
                gap: 12px;
                text-align: center;
                padding: 14px 18px;
                border-radius: 20px;
            }
            
            .logo h1 {
                font-size: 1.2rem;
                justify-content: center;
            }
            
            .user-info {
                justify-content: center;
                gap: 10px;
            }
            
            .user-info span {
                font-size: 0.8rem;
            }
            
            .user-info a {
                padding: 5px 10px;
                font-size: 0.75rem;
            }
            
            .nav-tabs {
                justify-content: center;
                gap: 8px;
            }
            
            .nav-tabs a {
                padding: 8px 16px;
                font-size: 0.75rem;
            }
            
            .card {
                padding: 16px;
                border-radius: 20px;
                margin-bottom: 20px;
            }
            
            .card h3 {
                font-size: 1.1rem;
                margin-bottom: 12px;
                padding-left: 12px;
            }
            
            .table th, .table td {
                padding: 10px 8px;
                font-size: 0.7rem;
            }
            
            .social-icons {
                gap: 15px;
            }
            
            .social-icons a {
                width: 40px;
                height: 40px;
            }
            
            .social-icons svg {
                width: 20px;
                height: 20px;
            }
            
            footer p {
                font-size: 0.65rem;
            }
            
            .empty-state {
                padding: 30px;
                font-size: 0.8rem;
            }
        }

        /* HP kecil (max 480px) */
        @media (max-width: 480px) {
            body {
                padding: 8px;
            }
            
            .table th, .table td {
                padding: 8px 6px;
                font-size: 0.65rem;
            }
            
            .empty-state {
                padding: 20px;
                font-size: 0.75rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="top-bar">
            <div class="logo"><h1>🧼 Washify - Admin Panel</h1></div>
            <div class="user-info">
                <span>👑 Admin</span>
                <a href="../logout.php">🚪 Logout</a>
            </div>
        </div>

        <div class="nav-tabs">
            <a href="index.php">📊 Dashboard</a>
            <a href="users.php" class="active">👥 Data User</a>
            <a href="orders.php">📦 Kelola Order</a>
        </div>

        <div class="card">
            <h3>👥 Daftar Customer</h3>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>Nama Lengkap</th>
                            <th>Alamat</th>
                            <th>Telepon</th>
                            <th>Tanggal Daftar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($users) == 0): ?>
                            <tr>
                                <td colspan="6" class="empty-state">📭 Belum ada customer terdaftar</td>
                            </tr>
                        <?php endif; ?>
                        
                        <?php while ($row = mysqli_fetch_assoc($users)): ?>
                            <tr>
                                <td><?php echo $row['id_user']; ?></td>
                                <td><?php echo htmlspecialchars($row['username']); ?></td>
                                <td><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                                <td><?php echo htmlspecialchars($row['alamat']); ?></td>
                                <td><?php echo $row['telepon'] ?: '-'; ?></td>
                                <td><?php echo date('d/m/Y H:i', strtotime($row['created_at'])); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <footer>
            <div class="social-icons">
                <a href="https://instagram.com/eddlyaa__" target="_blank">
                    <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 2.163c3.204 0 3.584.012 4.85.07 1.366.062 2.633.334 3.608 1.308.975.975 1.246 2.242 1.308 3.608.058 1.266.07 1.646.07 4.85s-.012 3.584-.07 4.85c-.062 1.366-.334 2.633-1.308 3.608-.975.975-2.242 1.246-3.608 1.308-1.266.058-1.646.07-4.85.07s-3.584-.012-4.85-.07c-1.366-.062-2.633-.334-3.608-1.308-.975-.975-1.246-2.242-1.308-3.608-.058-1.266-.07-1.646-.07-4.85s.012-3.584.07-4.85c.062-1.366.334-2.633 1.308-3.608.975-.975 2.242-1.246 3.608-1.308 1.266-.058 1.646-.07 4.85-.07zM12 0C8.741 0 8.332.014 7.052.072 4.926.166 3.062.523 1.793 1.793.523 3.062.166 4.926.072 7.052.014 8.332 0 8.741 0 12s.014 3.668.072 4.948c.094 2.126.451 3.99 1.721 5.26 1.27 1.27 3.134 1.627 5.26 1.721 1.28.058 1.689.072 4.948.072s3.668-.014 4.948-.072c2.126-.094 3.99-.451 5.26-1.721 1.27-1.27 1.627-3.134 1.721-5.26.058-1.28.072-1.689.072-4.948s-.014-3.668-.072-4.948c-.094-2.126-.451-3.99-1.721-5.26C20.938.523 19.074.166 16.948.072 15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-10.845a1.44 1.44 0 11-2.88 0 1.44 1.44 0 012.88 0z"/>
                    </svg>
                </a>
                <a href="https://wa.me/6281547184307" target="_blank">
                    <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12.031 2.016c-4.97 0-9 4.03-9 9 0 1.594.422 3.141 1.219 4.5L3 21.984l6.469-1.734c1.313.703 2.813 1.078 4.344 1.078 4.969 0 9-4.031 9-9s-4.031-9-9-9zm0 16.5c-1.313 0-2.625-.328-3.75-.984l-3.75 1.031 1.031-3.656c-.703-1.219-1.078-2.578-1.078-3.984 0-4.125 3.375-7.5 7.5-7.5s7.5 3.375 7.5 7.5-3.375 7.5-7.5 7.5zm4.125-6.141c-.141-.094-.75-.375-.844-.422-.141-.047-.234-.047-.328.047s-.516.656-.656.797c-.094.141-.234.141-.422.047-.656-.328-1.406-.797-1.922-1.406-.141-.141-.047-.328.094-.469.094-.094.234-.234.328-.375.094-.141.047-.281-.047-.422-.047-.094-.422-1.031-.563-1.406-.141-.328-.281-.281-.422-.281h-.328c-.141 0-.422.094-.656.422-.281.281-1.078 1.078-1.078 2.531 0 1.453 1.031 2.844 1.172 3.047.141.188 1.969 3.094 4.781 4.313.656.281 1.219.422 1.688.563.703.187 1.406.141 1.922.047.656-.094 1.406-.656 1.594-1.313.188-.656.188-1.219.141-1.313-.047-.094-.188-.188-.422-.328z"/>
                    </svg>
                </a>
            </div>
            <p>&copy; 2026 Washify - Admin Panel</p>
        </footer>
    </div>
</body>
</html>