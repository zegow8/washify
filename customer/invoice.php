<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['id_user']) || $_SESSION['role'] != 'customer') {
    header("Location: ../login.php");
    exit();
}

$id_transaksi = $_GET['id'];
$id_user = $_SESSION['id_user'];

$query = mysqli_query($conn, "SELECT t.*, u.nama_lengkap, u.alamat, u.telepon, l.jenis_layanan, l.harga_per_kg 
    FROM transaksi t 
    JOIN users u ON t.id_user = u.id_user 
    JOIN layanan l ON t.id_layanan = l.id_layanan 
    WHERE t.id_transaksi = $id_transaksi AND t.id_user = $id_user");

if (mysqli_num_rows($query) == 0) {
    header("Location: riwayat.php?error=Invoice tidak ditemukan");
    exit();
}

$row = mysqli_fetch_assoc($query);
$total = $row['berat'] * $row['harga_per_kg'];

// CEK: Invoice hanya bisa diakses jika pesanan SUDAH SELESAI
// Syarat: LUNAS DAN SUDAH DIANTAR
$isSelesai = ($row['status_pembayaran'] == 'Lunas' && $row['status_antar'] == 'Sudah Diantar');

if (!$isSelesai) {
    // Jika belum selesai, redirect ke riwayat dengan pesan error
    header("Location: riwayat.php?error=Invoice hanya bisa diakses setelah pesanan lunas DAN sudah diantar!");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
    <title>Invoice #<?php echo $row['id_transaksi']; ?> - Washify</title>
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
            max-width: 900px;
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

        .invoice-box {
            background: white;
            border-radius: 24px;
            padding: 24px;
            box-shadow: 0 25px 45px -12px rgba(0,0,0,0.65), 0 0 0 1px #800000;
            transition: all 0.25s ease;
        }

        .invoice-box:hover {
            box-shadow: 0 30px 50px -14px black, 0 0 0 2px #800000;
        }

        .invoice-header {
            text-align: center;
            border-bottom: 2px solid #800000;
            padding-bottom: 20px;
            margin-bottom: 20px;
        }

        .invoice-header h1 {
            color: #800000;
            font-size: 2rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-bottom: 6px;
        }

        .invoice-header p {
            color: #800000;
            font-weight: 500;
            font-size: 0.85rem;
        }

        .status-selesai {
            background: linear-gradient(135deg, #80000015, #80000008);
            color: #800000;
            padding: 10px 16px;
            border-radius: 40px;
            text-align: center;
            margin-bottom: 20px;
            font-weight: 700;
            border: 1px solid #800000;
            animation: pulse 2s infinite;
            font-size: 0.85rem;
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.01); }
            100% { transform: scale(1); }
        }

        .invoice-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 24px;
            padding: 16px;
            background: rgba(128,0,0,0.04);
            border-radius: 16px;
            flex-wrap: wrap;
            gap: 16px;
        }

        .invoice-info div {
            flex: 1;
            font-size: 0.85rem;
        }

        .invoice-info strong {
            color: #800000;
        }

        .invoice-info p, .invoice-info div {
            color: #333;
            line-height: 1.5;
        }

        .invoice-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 24px;
        }

        .invoice-table th, .invoice-table td {
            padding: 10px 8px;
            border-bottom: 1px solid #f0e0e0;
            text-align: left;
            font-size: 0.8rem;
        }

        .invoice-table th {
            background: rgba(128,0,0,0.05);
            color: #800000;
            font-weight: 700;
        }

        .invoice-table td {
            color: #333;
        }

        .total-row {
            font-weight: bold;
            background: rgba(128,0,0,0.04);
        }

        .total-row td {
            color: #800000;
            font-size: 0.95rem;
        }

        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 40px;
            font-size: 0.7rem;
            font-weight: 700;
            margin-right: 6px;
        }

        .badge-lunas {
            background: #e8f5e9;
            color: #2e7d32;
        }

        .badge-sudah {
            background: #e3f2fd;
            color: #1565c0;
        }

        .footer-note {
            text-align: center;
            margin-top: 24px;
            padding-top: 16px;
            border-top: 1px solid #f0e0e0;
            font-size: 0.7rem;
            color: #999;
        }

        .action-buttons {
            text-align: center;
            margin-top: 20px;
            display: flex;
            gap: 12px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn-print, .btn-back {
            padding: 10px 20px;
            border-radius: 40px;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
            text-decoration: none;
            display: inline-block;
            border: none;
        }

        .btn-print {
            background: #800000;
            color: white;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        }

        .btn-print:hover {
            background: #9e1a1a;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.25);
        }

        .btn-back {
            background: #f0f0f0;
            color: #800000;
            border: 1px solid #800000;
        }

        .btn-back:hover {
            background: #800000;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        }

        /* Social Footer (for web view, not print) */
        .social-footer {
            text-align: center;
            margin-top: 24px;
            padding: 20px;
            background: white;
            border-radius: 24px;
            box-shadow: 0 8px 20px -8px rgba(0,0,0,0.35), 0 0 0 1px #800000;
        }

        .social-icons {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-bottom: 10px;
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

        .social-footer p {
            color: #800000;
            font-size: 0.7rem;
            font-weight: 500;
        }

        @media print {
            .no-print {
                display: none;
            }
            .invoice-box {
                box-shadow: none;
                padding: 0;
            }
            body {
                padding: 0;
                background: white;
            }
            .social-footer {
                display: none;
            }
            .status-selesai {
                border: 1px solid #800000;
                background: #f0f0f0;
            }
        }

        /* ========== RESPONSIVE HP ========== */
        @media (max-width: 650px) {
            body {
                padding: 12px;
            }
            
            .invoice-box {
                padding: 18px;
                border-radius: 20px;
            }
            
            .invoice-header h1 {
                font-size: 1.6rem;
            }
            
            .invoice-header p {
                font-size: 0.75rem;
            }
            
            .status-selesai {
                padding: 8px 12px;
                font-size: 0.75rem;
                border-radius: 30px;
            }
            
            .invoice-info {
                flex-direction: column;
                padding: 12px;
                gap: 12px;
            }
            
            .invoice-info div {
                font-size: 0.8rem;
            }
            
            .invoice-table th, .invoice-table td {
                padding: 8px 6px;
                font-size: 0.7rem;
            }
            
            .total-row td {
                font-size: 0.85rem;
            }
            
            .badge {
                padding: 3px 8px;
                font-size: 0.6rem;
            }
            
            .footer-note {
                font-size: 0.6rem;
            }
            
            .action-buttons {
                gap: 10px;
            }
            
            .btn-print, .btn-back {
                padding: 8px 16px;
                font-size: 0.75rem;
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
            
            .social-footer p {
                font-size: 0.6rem;
            }
        }

        /* HP kecil (max 480px) */
        @media (max-width: 480px) {
            body {
                padding: 8px;
            }
            
            .invoice-box {
                padding: 14px;
            }
            
            .invoice-header h1 {
                font-size: 1.4rem;
            }
            
            .invoice-table th, .invoice-table td {
                padding: 6px 4px;
                font-size: 0.65rem;
            }
            
            .status-selesai {
                font-size: 0.7rem;
            }
            
            .btn-print, .btn-back {
                padding: 6px 12px;
                font-size: 0.7rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="invoice-box">
            <div class="invoice-header">
                <h1>🧼 WASHIFY</h1>
                <p>Laundry Mudah & Cepat</p>
            </div>

            <div class="status-selesai">
                ✅ PESANAN TELAH SELESAI ✅
            </div>

            <div class="invoice-info">
                <div>
                    <strong>📄 INVOICE #<?php echo str_pad($row['id_transaksi'], 6, '0', STR_PAD_LEFT); ?></strong><br>
                    📅 Tanggal Order: <?php echo date('d/m/Y H:i', strtotime($row['tgl_masuk'])); ?><br>
                    ✅ Tanggal Selesai: <?php echo date('d/m/Y H:i', strtotime($row['tgl_selesai'])); ?>
                </div>
                <div>
                    <strong>👤 Pelanggan:</strong><br>
                    <?php echo htmlspecialchars($row['nama_lengkap']); ?><br>
                    📍 <?php echo htmlspecialchars($row['alamat']); ?><br>
                    📞 <?php echo $row['telepon'] ?: '-'; ?>
                </div>
            </div>

            <table class="invoice-table">
                <thead>
                    <tr>
                        <th>Layanan</th>
                        <th>Berat</th>
                        <th>Harga/kg</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><?php echo $row['jenis_layanan']; ?></td>
                        <td><?php echo $row['berat']; ?> kg</td>
                        <td>Rp <?php echo number_format($row['harga_per_kg'], 0, ',', '.'); ?></td>
                        <td>Rp <?php echo number_format($total, 0, ',', '.'); ?></td>
                    </tr>
                    <tr class="total-row">
                        <td colspan="3" style="text-align: right;"><strong>TOTAL</strong></td>
                        <td><strong>Rp <?php echo number_format($total, 0, ',', '.'); ?></strong></td>
                    </tr>
                </tbody>
            </table>

            <div style="margin-bottom: 16px; padding: 12px; background: rgba(128,0,0,0.02); border-radius: 12px;">
                <strong>💳 Metode Pembayaran:</strong> 
                <?php echo $row['metode_pembayaran'] ?: 'Tunai / Belum dipilih'; ?>
                <br><br>
                <strong>📊 Status:</strong>
                <span class="badge badge-lunas">✅ LUNAS</span>
                <span class="badge badge-sudah">🚚 SUDAH DIANTAR</span>
            </div>

            <div class="footer-note">
                <p>✨ Terima kasih telah menggunakan layanan Washify! ✨</p>
                <p>Laundry cepat, harum, dan kembali tepat waktu.</p>
            </div>

            <div class="action-buttons no-print">
                <button class="btn-print" onclick="window.print()">🖨️ Cetak / Simpan PDF</button>
                <a href="riwayat.php" class="btn-back">← Kembali ke Riwayat</a>
            </div>
        </div>

        <!-- Social Footer (only for web view) -->
        <div class="social-footer no-print">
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
        </div>
    </div>
</body>
</html>