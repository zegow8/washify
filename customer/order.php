<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['id_user']) || $_SESSION['role'] != 'customer') {
    header("Location: ../login.php");
    exit();
}

$id_user = $_SESSION['id_user'];
$nama = $_SESSION['nama_lengkap'];
$error = '';

// CEK DATA LENGKAP - WAJIB ADA ALAMAT & TELEPON
$user_query = mysqli_query($conn, "SELECT * FROM users WHERE id_user = $id_user");
$user = mysqli_fetch_assoc($user_query);

$isDataLengkap = (!empty($user['alamat']) && !empty($user['telepon']));

// Jika data belum lengkap, redirect ke profile dengan pesan error
if (!$isDataLengkap) {
    $_SESSION['error'] = "Harap lengkapi data alamat dan nomor telepon terlebih dahulu!";
    header("Location: profile.php");
    exit();
}

// Ambil layanan
$layanan = mysqli_query($conn, "SELECT * FROM layanan");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_layanan = $_POST['id_layanan'];
    $berat = $_POST['berat'];
    $alamat_antar = $_POST['alamat_antar'];
    $metode_bayar = $_POST['metode_bayar'];
    
    if ($berat <= 0) {
        $error = "Berat cucian harus lebih dari 0 kg!";
    } else {
        $harga_query = mysqli_query($conn, "SELECT harga_per_kg FROM layanan WHERE id_layanan = $id_layanan");
        $harga = mysqli_fetch_assoc($harga_query);
        $total_harga = $berat * $harga['harga_per_kg'];
        
        $status_bayar = ($metode_bayar && $metode_bayar != '') ? 'Lunas' : 'Belum Lunas';
        
        $query = "INSERT INTO transaksi (id_user, id_layanan, berat, status_pembayaran, metode_pembayaran, tgl_masuk, alamat_antar) 
                  VALUES ('$id_user', '$id_layanan', '$berat', '$status_bayar', " . ($metode_bayar ? "'$metode_bayar'" : "NULL") . ", NOW(), '$alamat_antar')";
        
        if (mysqli_query($conn, $query)) {
            header("Location: riwayat.php?success=Order berhasil ditambahkan");
            exit();
        } else {
            $error = "Gagal menyimpan transaksi: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
    <title>Order Laundry - Washify</title>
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
            max-width: 800px;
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
            margin-bottom: 20px;
            font-size: 1.3rem;
            border-left: 4px solid #800000;
            padding-left: 14px;
        }

        /* Error */
        .error {
            background: #fff0f0;
            border-left: 5px solid #800000;
            color: #a11;
            padding: 12px 16px;
            border-radius: 20px;
            margin-bottom: 20px;
            font-weight: 600;
            font-size: 0.85rem;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            animation: errorShake 0.5s ease-out;
        }

        @keyframes errorShake {
            0% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
            100% { transform: translateX(0); }
        }

        /* Form */
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            color: #800000;
            font-weight: 700;
            margin-bottom: 6px;
            font-size: 0.8rem;
            letter-spacing: 0.3px;
        }

        .form-group input:not([readonly]),
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px 16px;
            border: 1.5px solid #e2c7c7;
            border-radius: 40px;
            font-size: 0.95rem;
            transition: 0.2s;
            font-family: inherit;
            background: white;
            -webkit-appearance: none;
            appearance: none;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: #800000;
            outline: none;
            box-shadow: 0 0 0 3px rgba(128,0,0,0.1);
        }

        .form-group input[readonly],
        .form-group input:disabled {
            background: #faf5f5;
            color: #800000;
            font-weight: 600;
        }

        .form-group textarea {
            border-radius: 20px;
            resize: vertical;
        }

        .form-group small {
            display: block;
            margin-top: 5px;
            color: #800000;
            font-size: 0.65rem;
        }

        /* Button */
        .btn-primary {
            background: #800000;
            color: white;
            border: none;
            width: 100%;
            padding: 14px;
            font-size: 1rem;
            font-weight: 800;
            border-radius: 40px;
            cursor: pointer;
            transition: 0.2s;
            box-shadow: 0 10px 18px -10px rgba(0,0,0,0.4);
            margin-top: 8px;
            letter-spacing: 1px;
        }

        .btn-primary:hover {
            background: #9e1a1a;
            transform: scale(1.01);
            box-shadow: 0 14px 24px -10px black;
        }

        .btn-primary:active {
            transform: scale(0.98);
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

        /* Total Harga */
        #total_harga {
            background: #faf5f5 !important;
            font-weight: bold;
            font-size: 1.2rem;
            color: #800000;
            text-align: center;
        }

        /* ========== RESPONSIVE HP ========== */
        @media (max-width: 650px) {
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
                padding: 18px;
                border-radius: 20px;
                margin-bottom: 20px;
            }
            
            .card h3 {
                font-size: 1.1rem;
                margin-bottom: 16px;
                padding-left: 12px;
            }
            
            .form-group {
                margin-bottom: 16px;
            }
            
            .form-group label {
                font-size: 0.75rem;
                margin-bottom: 5px;
            }
            
            .form-group input:not([readonly]),
            .form-group select,
            .form-group textarea {
                padding: 10px 14px;
                font-size: 0.9rem;
                border-radius: 36px;
            }
            
            .btn-primary {
                padding: 12px;
                font-size: 0.95rem;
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
            
            #total_harga {
                font-size: 1rem;
            }
        }

        /* HP kecil (max 480px) */
        @media (max-width: 480px) {
            body {
                padding: 8px;
            }
            
            .card {
                padding: 14px;
            }
            
            .form-group input:not([readonly]),
            .form-group select,
            .form-group textarea {
                padding: 8px 12px;
                font-size: 0.85rem;
            }
            
            .btn-primary {
                padding: 10px;
                font-size: 0.9rem;
            }
            
            .form-group label {
                font-size: 0.7rem;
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
            <a href="order.php" class="active">📝 Order</a>
            <a href="riwayat.php">📜 Riwayat Order</a>
        </div>

        <div class="card">
            <h3>📝 Form Order Laundry</h3>
            
            <?php if ($error): ?>
                <div class="error"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label>👤 Atas Nama</label>
                    <input type="text" value="<?php echo htmlspecialchars($user['nama_lengkap']); ?>" disabled>
                </div>

                <div class="form-group">
                    <label>📞 Nomor Telepon</label>
                    <input type="text" value="<?php echo htmlspecialchars($user['telepon']); ?>" disabled>
                </div>

                <div class="form-group">
                    <label>📍 Alamat Antar</label>
                    <textarea name="alamat_antar" rows="2" required><?php echo htmlspecialchars($user['alamat']); ?></textarea>
                    <small>💡 Alamat bisa diubah jika alamat pengantaran berbeda</small>
                </div>

                <div class="form-group">
                    <label>🧺 Jenis Layanan</label>
                    <select name="id_layanan" id="id_layanan" required onchange="hitungTotal()">
                        <option value="">-- Pilih Layanan --</option>
                        <?php while ($row = mysqli_fetch_assoc($layanan)): ?>
                            <option value="<?php echo $row['id_layanan']; ?>" data-harga="<?php echo $row['harga_per_kg']; ?>">
                                <?php echo $row['jenis_layanan'] . " - Rp " . number_format($row['harga_per_kg'], 0, ',', '.'); ?> /kg
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>⚖️ Berat (kg)</label>
                    <input type="number" name="berat" id="berat" step="0.1" required oninput="hitungTotal()" placeholder="Contoh: 2.5">
                </div>

                <div class="form-group">
                    <label>💳 Metode Pembayaran</label>
                    <select name="metode_bayar" id="metode_bayar">
                        <option value="">-- Pilih (kosongkan jika bayar nanti) --</option>
                        <option value="QRIS">QRIS</option>
                        <option value="ShopeePay">ShopeePay</option>
                        <option value="GoPay">GoPay</option>
                        <option value="OVO">OVO</option>
                        <option value="DANA">DANA</option>
                        <option value="SeaBank">SeaBank</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>💰 Total Harga</label>
                    <input type="text" id="total_harga" readonly value="Rp 0">
                </div>

                <button type="submit" class="btn-primary">📦 Pesan Sekarang</button>
            </form>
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

    <script>
        function hitungTotal() {
            const select = document.getElementById('id_layanan');
            const berat = parseFloat(document.getElementById('berat').value);
            const selectedOption = select.options[select.selectedIndex];
            const harga = selectedOption.dataset.harga;
            
            if (select.value && !isNaN(berat) && berat > 0 && harga) {
                const total = berat * harga;
                document.getElementById('total_harga').value = 'Rp ' + total.toLocaleString('id-ID');
            } else {
                document.getElementById('total_harga').value = 'Rp 0';
            }
        }
    </script>
</body>
</html>