<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['id_user']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

$success = '';
$error = '';

// Filter
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'semua';
$query_order = "SELECT t.*, u.nama_lengkap, u.alamat, l.jenis_layanan, l.harga_per_kg 
    FROM transaksi t 
    JOIN users u ON t.id_user = u.id_user 
    JOIN layanan l ON t.id_layanan = l.id_layanan";

if ($filter == 'belum_bayar') {
    $query_order .= " WHERE t.status_pembayaran = 'Belum Lunas'";
} elseif ($filter == 'belum_diantar') {
    $query_order .= " WHERE t.status_antar = 'Belum Diantar'";
} elseif ($filter == 'sudah_diantar') {
    $query_order .= " WHERE t.status_antar = 'Sudah Diantar'";
}

$query_order .= " ORDER BY t.tgl_masuk DESC";
$orders = mysqli_query($conn, $query_order);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
    <title>Kelola Order - Washify Admin</title>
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

        .success, .error {
            padding: 12px 16px;
            border-radius: 20px;
            margin-bottom: 20px;
            font-weight: 600;
            font-size: 0.85rem;
            animation: fadeInUp 0.4s ease;
        }

        .success {
            background: #e8f5e9;
            border-left: 5px solid #2e7d32;
            color: #1e5a1e;
        }

        .error {
            background: #fff0f0;
            border-left: 5px solid #800000;
            color: #a11;
            animation: errorShake 0.5s ease-out;
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes errorShake {
            0% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
            100% { transform: translateX(0); }
        }

        .card {
            background: white;
            border-radius: 24px;
            padding: 20px;
            margin-bottom: 24px;
            box-shadow: 0 12px 28px -10px rgba(0,0,0,0.4), 0 0 0 1px #800000;
            transition: all 0.25s ease;
        }

        .card:hover {
            box-shadow: 0 20px 35px -12px black, 0 0 0 2px #800000;
        }

        .filter-buttons {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .btn-filter {
            background: white;
            color: #800000;
            border: 1px solid #800000;
            padding: 8px 16px;
            border-radius: 40px;
            text-decoration: none;
            font-weight: 600;
            transition: 0.2s;
            display: inline-block;
            font-size: 0.8rem;
        }

        .btn-filter:hover {
            background: #800000;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        }

        .table-responsive {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            min-width: 900px;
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

        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 40px;
            font-size: 0.65rem;
            font-weight: 700;
        }

        .badge-lunas {
            background: #e8f5e9;
            color: #2e7d32;
        }

        .badge-belum {
            background: #fff0f0;
            color: #800000;
        }

        .badge-sudah {
            background: #e3f2fd;
            color: #1565c0;
        }

        .btn-antar {
            background: #800000;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 40px;
            font-size: 0.7rem;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
        }

        .btn-antar:hover {
            background: #9e1a1a;
            transform: scale(1.02);
            box-shadow: 0 4px 12px black;
        }

        .btn-disabled {
            background: #e0e0e0;
            color: #999;
            border: none;
            padding: 6px 12px;
            border-radius: 40px;
            font-size: 0.7rem;
            font-weight: 600;
            cursor: not-allowed;
        }

        .text-muted {
            color: #2e7d32;
            font-weight: 600;
            font-size: 0.7rem;
        }

        .empty-state {
            text-align: center;
            padding: 40px;
            color: #800000;
            font-size: 0.9rem;
        }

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

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            align-items: center;
            justify-content: center;
            z-index: 1000;
        }

        .modal-content {
            background: white;
            border-radius: 28px;
            max-width: 400px;
            width: 90%;
            box-shadow: 0 30px 50px -15px black, 0 0 0 2px #800000;
            animation: modalSlide 0.3s ease;
        }

        @keyframes modalSlide {
            from { transform: translateY(-30px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        .modal-header {
            padding: 18px 22px;
            border-bottom: 1px solid #f0e0e0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-header h3 {
            color: #800000;
            font-size: 1.1rem;
        }

        .close {
            font-size: 26px;
            cursor: pointer;
            color: #800000;
        }

        .modal-body {
            padding: 20px 22px;
        }

        .modal-body p {
            margin-bottom: 10px;
            color: #333;
            line-height: 1.5;
            font-size: 0.9rem;
        }

        .modal-body strong {
            color: #800000;
        }

        .modal-footer {
            padding: 16px 22px;
            display: flex;
            gap: 12px;
            justify-content: flex-end;
            border-top: 1px solid #f0e0e0;
        }

        .btn-secondary {
            background: #eee;
            border: none;
            padding: 8px 18px;
            border-radius: 40px;
            cursor: pointer;
            font-weight: 600;
            font-size: 0.8rem;
            transition: 0.2s;
        }

        .btn-secondary:hover {
            background: #ddd;
        }

        .btn-primary {
            background: #800000;
            color: white;
            border: none;
            padding: 8px 18px;
            border-radius: 40px;
            cursor: pointer;
            font-weight: 600;
            font-size: 0.8rem;
            transition: 0.2s;
        }

        .btn-primary:hover {
            background: #9e1a1a;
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
            
            .filter-buttons {
                gap: 8px;
                justify-content: center;
            }
            
            .btn-filter {
                padding: 6px 12px;
                font-size: 0.7rem;
            }
            
            .table th, .table td {
                padding: 10px 8px;
                font-size: 0.7rem;
            }
            
            .badge {
                padding: 3px 8px;
                font-size: 0.6rem;
            }
            
            .btn-antar, .btn-disabled {
                padding: 5px 10px;
                font-size: 0.65rem;
            }
            
            .text-muted {
                font-size: 0.65rem;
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
            
            .modal-content {
                width: 92%;
                border-radius: 24px;
            }
            
            .modal-header {
                padding: 14px 18px;
            }
            
            .modal-header h3 {
                font-size: 1rem;
            }
            
            .modal-body {
                padding: 16px 18px;
            }
            
            .modal-body p {
                font-size: 0.85rem;
            }
            
            .modal-footer {
                padding: 14px 18px;
            }
            
            .btn-secondary, .btn-primary {
                padding: 6px 14px;
                font-size: 0.75rem;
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
            
            .badge {
                padding: 2px 6px;
                font-size: 0.55rem;
            }
            
            .btn-filter {
                padding: 5px 10px;
                font-size: 0.65rem;
            }
            
            .empty-state {
                padding: 30px;
                font-size: 0.8rem;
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
            <a href="users.php">👥 Data User</a>
            <a href="orders.php" class="active">📦 Kelola Order</a>
        </div>

        <?php if ($success): ?>
            <div class="success">✅ <?php echo $success; ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="error">❌ <?php echo $error; ?></div>
        <?php endif; ?>

        <div class="card">
            <div class="filter-buttons">
                <a href="?filter=semua" class="btn-filter">📋 Semua</a>
                <a href="?filter=belum_bayar" class="btn-filter">⏳ Belum Bayar</a>
                <a href="?filter=belum_diantar" class="btn-filter">📦 Belum Diantar</a>
                <a href="?filter=sudah_diantar" class="btn-filter">✅ Sudah Diantar</a>
            </div>

            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Customer</th>
                            <th>Layanan</th>
                            <th>Berat</th>
                            <th>Total</th>
                            <th>Status Bayar</th>
                            <th>Status Antar</th>
                            <th>Tgl Order</th>
                            <th>Tgl Selesai</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($orders) == 0): ?>
                            <tr>
                                <td colspan="10" class="empty-state">📭 Tidak ada transaksi ditemukan</td>
                            </tr>
                        <?php endif; ?>
                        
                        <?php while ($row = mysqli_fetch_assoc($orders)): 
                            $total = $row['berat'] * $row['harga_per_kg'];
                        ?>
                            <tr>
                                <td>#<?php echo $row['id_transaksi']; ?></td>
                                <td><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                                <td><?php echo $row['jenis_layanan']; ?></td>
                                <td><?php echo $row['berat']; ?> kg</td>
                                <td>Rp <?php echo number_format($total, 0, ',', '.'); ?></td>
                                <td>
                                    <?php if ($row['status_pembayaran'] == 'Lunas'): ?>
                                        <span class="badge badge-lunas">✅ Lunas</span>
                                        <?php if ($row['metode_pembayaran']): ?>
                                            <small style="display:block; font-size:0.6rem;">(<?php echo $row['metode_pembayaran']; ?>)</small>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="badge badge-belum">⏳ Belum Bayar</span>
                                    <?php endif; ?>
                                  </td>
                                <td>
                                    <?php if ($row['status_antar'] == 'Sudah Diantar'): ?>
                                        <span class="badge badge-sudah">🚚 Sudah</span>
                                    <?php else: ?>
                                        <span class="badge badge-belum">📦 Belum</span>
                                    <?php endif; ?>
                                  </td>
                                <td><?php echo date('d/m/Y H:i', strtotime($row['tgl_masuk'])); ?></td>
                                <td>
                                    <?php echo $row['tgl_selesai'] ? date('d/m/Y H:i', strtotime($row['tgl_selesai'])) : '-'; ?>
                                  </td>
                                <td>
                                    <?php if ($row['status_antar'] == 'Belum Diantar'): ?>
                                        <?php if ($row['status_pembayaran'] == 'Belum Lunas'): ?>
                                            <button class="btn-disabled" disabled title="Bayar dulu baru bisa diantar">🔒 Belum Bayar</button>
                                        <?php else: ?>
                                            <button class="btn-antar" data-id="<?php echo $row['id_transaksi']; ?>">🚚 Tandai Diantar</button>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="text-muted">✅ Selesai</span>
                                    <?php endif; ?>
                                  </td>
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

    <!-- Modal Konfirmasi Antar -->
    <div id="modalAntar" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>🚚 Konfirmasi Pengantaran</h3>
                <span class="close">&times;</span>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin order ini sudah <strong>DIANTAR</strong>?</p>
                <p>Status pembayaran akan otomatis menjadi <strong>LUNAS</strong> dan tanggal selesai akan tercatat.</p>
            </div>
            <div class="modal-footer">
                <button class="btn-secondary" id="batalAntarBtn">Batal</button>
                <button class="btn-primary" id="konfirmasiAntarBtn">Ya, Sudah Diantar</button>
            </div>
        </div>
    </div>

    <script>
        const modal = document.getElementById('modalAntar');
        let transaksiId = null;

        document.querySelectorAll('.btn-antar').forEach(btn => {
            btn.onclick = function() {
                transaksiId = this.dataset.id;
                modal.style.display = 'flex';
            };
        });

        function closeModal() {
            modal.style.display = 'none';
            transaksiId = null;
        }

        document.querySelector('.close').onclick = closeModal;
        document.getElementById('batalAntarBtn').onclick = closeModal;
        window.onclick = function(e) {
            if (e.target == modal) closeModal();
        };

        document.getElementById('konfirmasiAntarBtn').onclick = function() {
            if (transaksiId) {
                window.location.href = 'update_antar.php?id=' + transaksiId;
            }
        };
    </script>
</body>
</html>