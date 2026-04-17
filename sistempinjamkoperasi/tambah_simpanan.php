<?php
include 'db.php'; // Koneksi ke database

// Validasi data dari form
$no_transaksi = isset($_POST['no_transaksi']) ? $_POST['no_transaksi'] : '';
$tanggal = isset($_POST['tanggal']) ? $_POST['tanggal'] : '';
$anggota = isset($_POST['anggota']) ? $_POST['anggota'] : '';
$simpanan_pokok = isset($_POST['simpanan_pokok']) ? $_POST['simpanan_pokok'] : 0;
$simpanan_wajib = isset($_POST['simpanan_wajib']) ? $_POST['simpanan_wajib'] : 0;
$simpanan_sukarela = isset($_POST['simpanan_sukarela']) ? $_POST['simpanan_sukarela'] : 0;

// Query insert data
$query = "INSERT INTO simpanan (no_transaksi, tanggal, anggota, simpanan_pokok, simpanan_wajib, simpanan_sukarela) 
          VALUES ('$no_transaksi', '$tanggal', '$anggota', '$simpanan_pokok', '$simpanan_wajib', '$simpanan_sukarela')";

if (mysqli_query($conn, $query)) {
    header("Location: simpanan.php");
    exit();
} else {
    echo "Gagal menambahkan data: " . mysqli_error($koneksi);
}
