<?php
include 'db.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // Pastikan ID adalah angka
    $query = "DELETE FROM simpanan WHERE id = $id";

    if (mysqli_query($conn, $query)) {
        header("Location: simpanan.php"); // Kembali ke halaman utama
        exit();
    } else {
        echo "Error deleting record: " . mysqli_error($conn); // Debug jika gagal
    }
} else {
    echo "ID tidak ditemukan.";
}
