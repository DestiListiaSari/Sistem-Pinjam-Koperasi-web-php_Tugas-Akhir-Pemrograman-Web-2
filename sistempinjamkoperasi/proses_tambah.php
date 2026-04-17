<?php
// Koneksi ke database
$conn = mysqli_connect("localhost", "root", "", "koperasi1");

// Periksa koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Tangani form "Tambah Anggota"
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $no_anggota = $_POST['no_anggota'];
    $nama = $_POST['nama'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $tempat_lahir = $_POST['tempat_lahir'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $alamat = $_POST['alamat'];
    $pokok = $_POST['pokok'];
    $wajib = $_POST['wajib'];
    $sukarela = $_POST['sukarela'];
    $tanggal_bergabung = $_POST['tanggal_bergabung'];

    // Query untuk menyimpan data anggota
    $query = "INSERT INTO anggota (id_anggota, nama, jenis_kelamin, tempat_lahir, tanggal_lahir, alamat, pokok, wajib, sukarela, tanggal_bergabung) 
              VALUES ('$no_anggota', '$nama', '$jenis_kelamin', '$tempat_lahir', '$tanggal_lahir', '$alamat', '$pokok', '$wajib', '$sukarela', '$tanggal_bergabung')";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Data anggota berhasil ditambahkan!');</script>";
    } else {
        echo "<script>alert('Terjadi kesalahan: " . mysqli_error($conn) . "');</script>";
    }
}

// Query untuk mengambil data anggota
$sql = "SELECT * FROM anggota";
$result = mysqli_query($conn, $sql);

// Periksa apakah query berhasil
if (!$result) {
    die("Terjadi kesalahan pada query: " . mysqli_error($conn));
}
