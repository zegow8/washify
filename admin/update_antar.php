<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['id_user']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

$id = $_GET['id'];

// UPDATE MANUAL (tanpa trigger) 
// Set status antar, status bayar, dan tanggal selesai sekaligus
$query = "UPDATE transaksi SET 
    status_antar = 'Sudah Diantar',
    status_pembayaran = 'Lunas',
    tgl_selesai = NOW()
WHERE id_transaksi = $id";

if (mysqli_query($conn, $query)) {
    header("Location: orders.php?success=Order berhasil diantar & lunas");
} else {
    header("Location: orders.php?error=Gagal update: " . mysqli_error($conn));
}
exit();
?>