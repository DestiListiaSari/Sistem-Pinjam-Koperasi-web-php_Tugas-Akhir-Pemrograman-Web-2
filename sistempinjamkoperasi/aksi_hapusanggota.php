<?php
// Koneksi ke database
$conn = mysqli_connect("localhost", "root", "", "koperasi1");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

$id = $_GET['id'];
$query = "DELETE FROM anggota WHERE id_anggota = '$id'";

if (mysqli_query($conn, $query)) {
    header("Location: anggota.php");
    exit;
} else {
    echo "Gagal menghapus data: " . mysqli_error($conn);
}
