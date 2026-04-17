<?php
include 'db.php'; // Pastikan file koneksi ke database sudah benar

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data dari form
    $id = $_POST['id'];
    $no_transaksi = $_POST['no_transaksi'];
    $tanggal = $_POST['tanggal'];
    $anggota = $_POST['anggota'];
    $simpanan_pokok = $_POST['simpanan_pokok'];
    $simpanan_wajib = $_POST['simpanan_wajib'];
    $simpanan_sukarela = $_POST['simpanan_sukarela'];

    // Query untuk mengupdate data tanpa file upload
    $query = "UPDATE simpanan 
              SET no_transaksi='$no_transaksi', 
                  tanggal='$tanggal', 
                  anggota='$anggota', 
                  simpanan_pokok='$simpanan_pokok', 
                  simpanan_wajib='$simpanan_wajib', 
                  simpanan_sukarela='$simpanan_sukarela' 
              WHERE id=$id";

    // Eksekusi query
    if (mysqli_query($conn, $query)) {
        header("Location: simpanan.php"); // Kembali ke halaman utama
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
