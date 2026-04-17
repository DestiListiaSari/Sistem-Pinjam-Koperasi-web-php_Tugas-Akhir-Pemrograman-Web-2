<?php
include 'db.php'; // Koneksi ke database

// Validasi dan filter input
$no_pinjaman = mysqli_real_escape_string($conn, $_POST['no_pinjaman']);
$tanggal = mysqli_real_escape_string($conn, $_POST['tanggal']);
$id_anggota = mysqli_real_escape_string($conn, $_POST['anggota']);
$jumlah = (float) $_POST['jumlah'];
$bunga = (float) $_POST['bunga'];
$tipe_bunga = $_POST['tipe_bunga'];
$lama = (int) $_POST['lama'];
$angsuran = $_POST['angsuran'];


// Hitung angsuran
$total_bunga = $jumlah * ($bunga / 100) * $lama;
$total_pinjaman = $jumlah + $total_bunga;
$angsuran = $total_pinjaman / $lama;

// Query insert data
$query = "INSERT INTO pinjaman (no_pinjaman, tanggal, id_anggota, jumlah, bunga, lama, angsuran) 
          VALUES ('$no_pinjaman', '$tanggal', '$id_anggota', $jumlah, $bunga, $lama, $angsuran)";

if (mysqli_query($conn, $query)) {
    header("Location: pinjaman.php");
    exit();
} else {
    echo "Gagal menambahkan data: " . mysqli_error($conn);
}
