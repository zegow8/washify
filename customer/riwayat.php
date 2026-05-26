<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['id_user']) || $_SESSION['role'] != 'customer') {
    header("Location: ../login.php");
    exit();
}

$id_user = $_SESSION['id_user'];
$nama = $_SESSION['nama_lengkap'];

$query = mysqli_query($conn, "SELECT t.*, l.jenis_layanan, l.harga_per_kg 
    FROM transaksi t 
    JOIN layanan l ON t.id_layanan = l.id_layanan 
    WHERE t.id_user = $id_user 
    ORDER BY t.tgl_masuk DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
    <title>Riwayat Order - Washify</title>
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
            font-size: 1.6rem;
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

        /* Success & Error */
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

        /* Table */
        .table-responsive {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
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

        /* Badges */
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

        /* Buttons */
        .btn-invoice {
            background: #80000010;
            color: #800000;
            border: 1px solid #800000;
            padding: 6px 12px;
            border-radius: 40px;
            text-decoration: none;
            font-size: 0.7rem;
            font-weight: 700;
            transition: 0.2s;
            display: inline-block;
            margin-right: 6px;
        }

        .btn-invoice:hover {
            background: #800000;
            color: white;
            transform: scale(1.02);
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        }

        .btn-bayar {
            background: #800000;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 40px;
            font-size: 0.7rem;
            font-weight: 700;
            cursor: pointer;
            transition: 0.2s;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
        }

        .btn-bayar:hover {
            background: #9e1a1a;
            transform: scale(1.02);
            box-shadow: 0 4px 12px black;
        }

        .text-muted {
            color: #aaa;
            font-size: 0.65rem;
            font-style: italic;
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

        /* Modal */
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
            from {
                transform: translateY(-30px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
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
            margin-bottom: 16px;
            font-size: 0.95rem;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-group label {
            display: block;
            color: #800000;
            font-weight: 600;
            margin-bottom: 6px;
            font-size: 0.8rem;
        }

        .form-group select, .form-group input {
            width: 100%;
            padding: 10px 14px;
            border: 1.5px solid #e2c7c7;
            border-radius: 40px;
            font-size: 0.9rem;
            transition: 0.2s;
            -webkit-appearance: none;
            appearance: none;
        }

        .form-group select:focus, .form-group input:focus {
            border-color: #800000;
            outline: none;
            box-shadow: 0 0 0 3px rgba(128,0,0,0.1);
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
                font-size: 1.4rem;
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
                padding: 8px 6px;
                font-size: 0.7rem;
            }
            
            .badge {
                padding: 3px 8px;
                font-size: 0.6rem;
            }
            
            .btn-invoice, .btn-bayar {
                padding: 5px 10px;
                font-size: 0.65rem;
                margin-right: 4px;
            }
            
            .text-muted {
                font-size: 0.55rem;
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
                padding: 6px 4px;
                font-size: 0.65rem;
            }
            
            .badge {
                padding: 2px 6px;
                font-size: 0.55rem;
            }
            
            .btn-invoice, .btn-bayar {
                padding: 4px 8px;
                font-size: 0.6rem;
            }
            
            .text-muted {
                font-size: 0.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="top-bar">
            <div class="logo"><h1>🧼 Washify</h1></div>
            <div class="user-info">
                <span>👋 Halo, <?php echo htmlspecialchars($nama); ?></span>
                <a href="profile.php">👤 Profile</a>
                <a href="../logout.php">🚪 Logout</a>
            </div>
        </div>

        <div class="nav-tabs">
            <a href="index.php">📊 Dashboard</a>
            <a href="order.php">📝 Order</a>
            <a href="riwayat.php" class="active">📜 Riwayat Order</a>
        </div>

        <div class="card">
            <h3>📜 Semua Transaksi</h3>
            
            <?php if (isset($_GET['success'])): ?>
                <div class="success">✅ <?php echo htmlspecialchars($_GET['success']); ?></div>
            <?php endif; ?>
            <?php if (isset($_GET['error'])): ?>
                <div class="error">❌ <?php echo htmlspecialchars($_GET['error']); ?></div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Tgl Order</th>
                            <th>Tgl Selesai</th>
                            <th>Layanan</th>
                            <th>Berat</th>
                            <th>Total</th>
                            <th>Status Bayar</th>
                            <th>Status Antar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($query) == 0): ?>
                            <tr>
                                <td colspan="9" style="text-align: center; padding: 30px; color: #800000;">📭 Belum ada transaksi</td>
                            </tr>
                        <?php endif; ?>
                        
                        <?php while ($row = mysqli_fetch_assoc($query)): 
                            $total = $row['berat'] * $row['harga_per_kg'];
                            $isSelesai = ($row['status_pembayaran'] == 'Lunas' && $row['status_antar'] == 'Sudah Diantar');
                        ?>
                            <tr>
                                <td>#<?php echo $row['id_transaksi']; ?></td>
                                <td><?php echo date('d/m/Y H:i', strtotime($row['tgl_masuk'])); ?></td>
                                <td>
                                    <?php echo $row['tgl_selesai'] ? date('d/m/Y H:i', strtotime($row['tgl_selesai'])) : '-'; ?>
                                </td>
                                <td><?php echo $row['jenis_layanan']; ?></td>
                                <td><?php echo $row['berat']; ?> kg</td>
                                <td>Rp <?php echo number_format($total, 0, ',', '.'); ?></td>
                                <td>
                                    <?php if ($row['status_pembayaran'] == 'Lunas'): ?>
                                        <span class="badge badge-lunas">✅ Lunas</span>
                                        <?php if ($row['metode_pembayaran']): ?>
                                            <small style="display:block;">(<?php echo $row['metode_pembayaran']; ?>)</small>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="badge badge-belum">⏳ Belum Bayar</span>
                                    <?php endif; ?>
                                  </td>
                                  <td>
                                    <?php if ($row['status_antar'] == 'Sudah Diantar'): ?>
                                        <span class="badge badge-sudah">🚚 Sudah Diantar</span>
                                    <?php else: ?>
                                        <span class="badge badge-belum">📦 Belum Diantar</span>
                                    <?php endif; ?>
                                  </td>
                                  <td>
                                    <?php if ($isSelesai): ?>
                                        <a href="invoice.php?id=<?php echo $row['id_transaksi']; ?>" class="btn-invoice">📄 Invoice</a>
                                    <?php else: ?>
                                        <span class="text-muted">🔒 Invoice belum tersedia</span>
                                    <?php endif; ?>
                                    
                                    <?php if ($row['status_pembayaran'] == 'Belum Lunas'): ?>
                                        <button class="btn-bayar" data-id="<?php echo $row['id_transaksi']; ?>" data-total="<?php echo $total; ?>">💰 Bayar</button>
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
            <p>&copy; 2026 Washify - Laundry Mudah & Cepat</p>
        </footer>
    </div>

    <!-- Modal Bayar -->
    <div id="modalBayar" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>💰 Pembayaran Laundry</h3>
                <span class="close">&times;</span>
            </div>
            <div class="modal-body">
                <p>Total yang harus dibayar: <strong id="totalBayar" style="color:#800000; font-size:1.2rem;">Rp 0</strong></p>
                <div class="form-group">
                    <label>Pilih Metode Pembayaran:</label>
                    <select id="metodeBayar" required>
                        <option value="">-- Pilih --</option>
                        <option value="QRIS">QRIS</option>
                        <option value="ShopeePay">ShopeePay</option>
                        <option value="GoPay">GoPay</option>
                        <option value="OVO">OVO</option>
                        <option value="DANA">DANA</option>
                        <option value="SeaBank">SeaBank</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Masukkan Total Bayar:</label>
                    <input type="number" id="jumlahBayar" placeholder="Masukkan nominal" required>
                    <small style="color:#800000;">Harus sesuai dengan total yang ditampilkan</small>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn-secondary" id="batalBtn">Batal</button>
                <button class="btn-primary" id="konfirmasiBtn">Konfirmasi Bayar</button>
            </div>
        </div>
    </div>

    <script>
        const modal = document.getElementById('modalBayar');
        let transaksiId = null;
        let total = 0;

        document.querySelectorAll('.btn-bayar').forEach(btn => {
            btn.onclick = function() {
                transaksiId = this.dataset.id;
                total = parseInt(this.dataset.total);
                document.getElementById('totalBayar').innerText = 'Rp ' + total.toLocaleString('id-ID');
                document.getElementById('jumlahBayar').value = '';
                document.getElementById('metodeBayar').value = '';
                modal.style.display = 'flex';
            };
        });

        function closeModal() {
            modal.style.display = 'none';
            transaksiId = null;
        }

        document.querySelector('.close').onclick = closeModal;
        document.getElementById('batalBtn').onclick = closeModal;
        window.onclick = function(e) {
            if (e.target == modal) closeModal();
        };

        document.getElementById('konfirmasiBtn').onclick = function() {
            const metode = document.getElementById('metodeBayar').value;
            const jumlah = parseInt(document.getElementById('jumlahBayar').value);
            
            if (!metode) {
                alert('Pilih metode pembayaran dulu!');
                return;
            }
            
            if (jumlah !== total) {
                alert('Jumlah bayar tidak sesuai! Harus Rp ' + total.toLocaleString('id-ID'));
                return;
            }
            
            window.location.href = 'bayar.php?id=' + transaksiId + '&metode=' + encodeURIComponent(metode);
        };
    </script>
</body>
</html>