<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['id_user']) || $_SESSION['role'] != 'customer') {
    header("Location: ../login.php");
    exit();
}

$id_transaksi = $_GET['id'];
$metode = $_GET['metode'];

$query = "UPDATE transaksi SET status_pembayaran = 'Lunas', metode_pembayaran = '$metode' WHERE id_transaksi = $id_transaksi AND id_user = " . $_SESSION['id_user'];

if (mysqli_query($conn, $query)) {
    header("Location: riwayat.php?success=Bayar berhasil");
} else {
    header("Location: riwayat.php?error=Gagal bayar");
}
exit();
?>